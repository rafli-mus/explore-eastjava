<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Addon;
use App\Models\Order;
use App\Models\Package;
use App\Services\TaskDispatcher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Transaksi pemesanan paket wisata.
 * - Wisatawan: lihat pesanan miliknya, pesan paket, batalkan, cetak e-voucher.
 * - Admin: lihat semua pesanan, tandai selesai, batalkan.
 */
class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        abort_if($user->isMitra(), 403, 'Mitra melihat tugas di panel mitra.');
        $query = Order::with(['package', 'user']);

        // Wisatawan hanya melihat pesanan miliknya sendiri.
        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($builder) use ($q) {
                $builder->where('code', 'like', "%{$q}%")
                    ->orWhere('contact_name', 'like', "%{$q}%")
                    ->orWhereHas('package', fn ($p) => $p->where('name', 'like', "%{$q}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('package_id')) {
            $query->where('package_id', $request->input('package_id'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('travel_date', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('travel_date', '<=', $request->input('date_to'));
        }

        $orders = $query->latest('travel_date')->latest('id')->paginate(10)->withQueryString();
        $packages = Package::orderBy('name')->get(['id', 'name']);

        return view('orders.index', ['orders' => $orders, 'packages' => $packages, 'statuses' => Order::STATUSES]);
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->isWisatawan(), 403, 'Hanya wisatawan yang bisa membuat pesanan.');

        $package = Package::active()->where('slug', $request->input('paket'))->first();
        if (! $package) {
            return redirect()->route('paket.index')->with('error', 'Pilih paket wisata terlebih dahulu.');
        }

        $package->load(['destinations', 'accommodation', 'prices']);
        $addons = Addon::active()->with('destination')->orderByDesc('price')->get();

        return view('orders.create', compact('package', 'addons'));
    }

    public function store(StoreOrderRequest $request)
    {
        $package = $request->package()->load('prices');
        $pax = $request->integer('pax');
        $pricePerPax = $package->priceFor($pax); // harga bertingkat sesuai jumlah peserta

        // Hitung semua harga di server dari database (bukan dari input form).
        $addons = Addon::active()->whereIn('id', $request->input('addons', []))->get();
        $addonRows = $addons->mapWithKeys(fn (Addon $addon) => [$addon->id => [
            'quantity' => $addon->quantityFor($pax),
            'price' => $addon->price,
            'subtotal' => $addon->price * $addon->quantityFor($pax),
        ]]);
        $addonsTotal = (int) $addonRows->sum('subtotal');

        $order = DB::transaction(function () use ($request, $package, $pax, $pricePerPax, $addonRows, $addonsTotal) {
            $order = Order::create([
                'code' => Order::generateCode(),
                'user_id' => $request->user()->id,
                'package_id' => $package->id,
                'travel_date' => $request->input('travel_date'),
                'pax' => $pax,
                'price_per_pax' => $pricePerPax,
                'addons_total' => $addonsTotal,
                'total_price' => $pricePerPax * $pax + $addonsTotal,
                'contact_name' => $request->input('contact_name'),
                'contact_phone' => $request->input('contact_phone'),
                'pickup_point' => $request->input('pickup_point'),
                'notes' => $request->input('notes'),
                'status' => Order::STATUS_PENDING,
            ]);

            $order->addons()->attach($addonRows->all());

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan dibuat! Upload bukti pembayaran dalam '.config('wisata.payment_deadline_hours').' jam agar tidak dibatalkan otomatis.');
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);

        $order->load(['package.destinations.category', 'package.accommodation', 'user', 'addons', 'payments.verifier', 'review',
            'partnerTasks' => fn ($q) => $q->with('partner.accommodation')->orderBy('starts_at')->orderBy('id')]);

        // Admin: daftar mitra aktif per jenis, untuk mengalihkan tugas yang ditolak.
        $penggantiMitra = request()->user()->isAdmin()
            ? \App\Models\Partner::active()->orderBy('name')->get()->groupBy('type')
            : collect();

        return view('orders.show', compact('order', 'penggantiMitra'));
    }

    // E-voucher / nota yang bisa dicetak atau disimpan sebagai PDF dari browser.
    public function invoice(Order $order)
    {
        $this->authorize('view', $order);

        $order->load(['package.destinations', 'package.accommodation', 'user', 'addons',
            'payments' => fn ($q) => $q->where('status', 'verified'), 'partnerTasks.partner.accommodation']);

        return view('orders.invoice', compact('order'));
    }

    public function cancel(Order $order)
    {
        $this->authorize('cancel', $order);

        $order->update(['status' => Order::STATUS_CANCELLED]);

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan dibatalkan.');
    }

    // Admin: tandai pesanan selesai (trip sudah berjalan & lunas).
    public function complete(Order $order)
    {
        $order->load('payments');

        if ($order->status !== Order::STATUS_CONFIRMED || ! $order->isFullyPaid()) {
            return back()->with('error', 'Pesanan hanya bisa diselesaikan jika sudah terkonfirmasi dan lunas.');
        }

        $order->update(['status' => Order::STATUS_DONE]);

        return back()->with('success', 'Pesanan '.$order->code.' ditandai selesai.');
    }

    // Admin: batalkan pesanan.
    public function adminCancel(Order $order)
    {
        if (in_array($order->status, [Order::STATUS_DONE, Order::STATUS_CANCELLED], true)) {
            return back()->with('error', 'Pesanan ini sudah tidak bisa dibatalkan.');
        }

        DB::transaction(function () use ($order, &$dibatalkan) {
            $order->update(['status' => Order::STATUS_CANCELLED]);
            // Tugas mitra yang masih berjalan ikut dibatalkan dan mitra diberi tahu.
            $dibatalkan = app(TaskDispatcher::class)->cancel($order);
        });

        return back()->with('success', 'Pesanan '.$order->code.' dibatalkan oleh admin.'
            .($dibatalkan ? " {$dibatalkan} tugas mitra ikut dibatalkan." : ''));
    }
}

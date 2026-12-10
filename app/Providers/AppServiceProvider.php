<?php

namespace App\Providers;

use App\Models\Message;
use App\Models\Order;
use App\Models\PartnerTask;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Nama hari/bulan pakai bahasa Indonesia, contoh: Jumat, 4 Desember 2026.
        Carbon::setLocale(config('app.locale'));

        // Hak akses: hanya admin yang boleh kelola master data dan verifikasi pembayaran.
        // Dipakai di route: ->middleware('can:admin'), di Blade: @can('admin').
        Gate::define('admin', fn (User $user): bool => $user->isAdmin());
        // Panel mitra: ->middleware('can:mitra'), di Blade: @can('mitra').
        Gate::define('mitra', fn (User $user): bool => $user->isMitra());

        // Angka badge di sidebar panel (jumlah yang perlu ditindaklanjuti).
        View::composer('layouts.panel', function ($view) {
            $user = auth()->user();
            $view->with('badges', match (true) {
                (bool) $user?->isAdmin() => [
                    'payments' => Payment::where('status', Payment::STATUS_PENDING)->count(),
                    'messages' => Message::whereNull('read_at')->count(),
                    'tasks_issue' => PartnerTask::where('status', PartnerTask::STATUS_DITOLAK)
                        ->whereHas('order', fn ($q) => $q->where('status', Order::STATUS_CONFIRMED))
                        ->whereNotExists(fn ($e) => $e->selectRaw('1')->from('partner_tasks as pengganti')
                            ->whereColumn('pengganti.order_id', 'partner_tasks.order_id')
                            ->whereColumn('pengganti.role', 'partner_tasks.role')
                            ->whereIn('pengganti.status', [PartnerTask::STATUS_BARU, PartnerTask::STATUS_DITERIMA, PartnerTask::STATUS_SELESAI]))
                        ->count(),
                ],
                (bool) $user?->isMitra() => ['tasks' => $user->partner ? $user->partner->tasks()->where('status', PartnerTask::STATUS_BARU)->count() : 0],
                default => ['unpaid' => $user ? $user->orders()->where('status', Order::STATUS_PENDING)->count() : 0],
            });
        });

        // Format uang di Blade: @rupiah($package->price) => Rp 150.000
        Blade::directive('rupiah', fn (string $expression): string => "<?php echo 'Rp '.number_format((int) ($expression), 0, ',', '.'); ?>");
    }
}

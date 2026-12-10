<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\PartnerTask;
use App\Models\User;
use App\Notifications\TugasDitolakMitra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

/**
 * Tugas mitra: daftar, detail, terima, tolak, selesai.
 */
class TaskController extends Controller
{
    public function index(Request $request)
    {
        $partner = $request->user()->partner;
        abort_unless($partner, 403);

        $status = $request->input('status');
        $query = $partner->tasks()->with('order.package')->latest('starts_at');
        if ($status && array_key_exists($status, PartnerTask::STATUSES)) {
            $query->where('status', $status);
        }

        return view('mitra.tasks.index', [
            'tasks' => $query->paginate(10)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function show(Request $request, PartnerTask $task)
    {
        $this->authorize('view', $task);
        $task->load('order.package', 'partner');

        // Tandai notifikasi tugas ini sudah dibaca.
        $request->user()->unreadNotifications->where('data.task_id', $task->id)->markAsRead();

        return view('mitra.tasks.show', ['task' => $task]);
    }

    public function accept(Request $request, PartnerTask $task)
    {
        $this->authorize('respond', $task);
        $data = $request->validate(['partner_note' => ['nullable', 'string', 'max:255']], [], ['partner_note' => 'catatan']);

        $task->update([
            'status' => PartnerTask::STATUS_DITERIMA,
            'partner_note' => $data['partner_note'] ?? null,
            'responded_at' => now(),
        ]);

        return back()->with('success', 'Tugas '.$task->order->code.' diterima. Detail Anda kini terlihat oleh client.');
    }

    public function reject(Request $request, PartnerTask $task)
    {
        $this->authorize('respond', $task);
        $data = $request->validate(['partner_note' => ['required', 'string', 'max:255']], [], ['partner_note' => 'alasan penolakan']);

        $task->update([
            'status' => PartnerTask::STATUS_DITOLAK,
            'partner_note' => $data['partner_note'],
            'responded_at' => now(),
        ]);

        // Admin diberi tahu supaya segera mengalihkan ke mitra lain.
        Notification::send(User::where('role', User::ROLE_ADMIN)->get(), new TugasDitolakMitra($task));

        return back()->with('success', 'Tugas ditolak. Admin akan mengalihkan ke mitra lain.');
    }

    public function complete(Request $request, PartnerTask $task)
    {
        $this->authorize('complete', $task);
        $task->update(['status' => PartnerTask::STATUS_SELESAI, 'completed_at' => now()]);

        return back()->with('success', 'Tugas ditandai selesai. Terima kasih!');
    }

    public function profile(Request $request)
    {
        $partner = $request->user()->partner;
        abort_unless($partner, 403);

        return view('mitra.profile', ['partner' => $partner->load('accommodation')]);
    }
}

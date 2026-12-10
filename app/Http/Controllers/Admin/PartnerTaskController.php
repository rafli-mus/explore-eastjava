<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Models\PartnerTask;
use App\Services\TaskDispatcher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Admin mengalihkan tugas yang ditolak ke mitra lain dengan jenis yang sama.
 */
class PartnerTaskController extends Controller
{
    public function reassign(Request $request, PartnerTask $task, TaskDispatcher $dispatcher)
    {
        if ($task->status !== PartnerTask::STATUS_DITOLAK) {
            return back()->with('error', 'Hanya tugas yang ditolak yang bisa dialihkan.');
        }

        $data = $request->validate([
            'partner_id' => ['required', Rule::exists('partners', 'id')->where('type', $task->role)->where('is_active', true)],
        ], [
            'partner_id.exists' => 'Pilih mitra '.(Partner::TYPES[$task->role] ?? $task->role).' yang aktif.',
        ]);

        $baru = DB::transaction(fn () => $dispatcher->reassign($task, Partner::findOrFail($data['partner_id'])));

        return back()->with('success', 'Tugas dialihkan ke '.$baru->partner->name.'.');
    }
}

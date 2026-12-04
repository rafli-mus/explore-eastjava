<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

/**
 * Kotak masuk pesan dari form kontak (pertanyaan, trip custom, sewa mobil).
 */
class MessageController extends Controller
{
    public function index(Request $request)
    {
        $query = Message::with('vehicle');

        if ($request->filled('subject')) {
            $query->where('subject', $request->input('subject'));
        }

        if ($request->input('status') === 'belum') {
            $query->whereNull('read_at');
        }

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(fn ($b) => $b->where('name', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%")->orWhere('body', 'like', "%{$q}%"));
        }

        return view('admin.messages.index', [
            'messages' => $query->latest()->paginate(10)->withQueryString(),
            'subjects' => Message::SUBJECTS,
        ]);
    }

    // Tandai sudah dibaca / dibalas.
    public function read(Message $message)
    {
        $message->update(['read_at' => $message->read_at ? null : now()]);

        return back()->with('success', $message->read_at ? 'Pesan ditandai sudah ditindaklanjuti.' : 'Pesan ditandai belum dibaca.');
    }

    public function destroy(Message $message)
    {
        $message->delete();

        return back()->with('success', 'Pesan dihapus.');
    }
}

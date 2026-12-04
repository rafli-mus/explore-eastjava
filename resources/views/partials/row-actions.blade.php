{{-- Tombol edit & hapus di tabel. @include('partials.row-actions', ['edit' => url, 'delete' => url, 'confirm' => 'Hapus X?']) --}}
<div class="flex justify-end gap-2">
    <a href="{{ $edit }}" class="btn btn-secondary btn-sm">Edit</a>
    <form method="POST" action="{{ $delete }}" data-confirm="{{ $confirm ?? 'Yakin hapus data ini?' }}">
        @csrf @method('DELETE')
        <button class="btn btn-sm border border-rose-200 text-rose-600 hover:bg-rose-50">Hapus</button>
    </form>
</div>

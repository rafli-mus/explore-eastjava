{{-- Judul halaman admin + tombol tambah. @include('partials.admin-head', ['title' => '', 'subtitle' => '', 'create' => 'admin.x.create', 'createLabel' => '+ Tambah']) --}}
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <h2 class="page-title">{{ $title }}</h2>
        @isset($subtitle) <p class="mt-1 text-sm text-slate-500">{{ $subtitle }}</p> @endisset
    </div>
    @isset($create)
        <a href="{{ route($create) }}" class="btn btn-primary">{{ $createLabel ?? '+ Tambah' }}</a>
    @endisset
</div>

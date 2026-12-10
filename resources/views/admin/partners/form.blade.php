@extends('layouts.panel')

@section('title', $partner->exists ? 'Edit Mitra' : 'Tambah Mitra')

@section('content')
    @php($type = old('type', $partner->type))
    <form method="POST" action="{{ $partner->exists ? route('admin.partners.update', $partner) : route('admin.partners.store') }}"
          class="mx-auto grid max-w-5xl gap-6 lg:grid-cols-[1fr_320px]" novalidate>
        @csrf
        @if ($partner->exists) @method('PUT') @endif

        <div class="card space-y-5 p-5 sm:p-6">
            <h2 class="page-title">{{ $partner->exists ? 'Edit '.$partner->name : 'Tambah Mitra' }}</h2>
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="name" class="label">Nama usaha</label>
                    <input id="name" name="name" value="{{ old('name', $partner->name) }}" class="input @error('name') input-error @enderror">
                    @error('name') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="type" class="label">Jenis mitra</label>
                    <select id="type" name="type" class="input @error('type') input-error @enderror" data-partner-type>
                        @foreach ($types as $value => $label)
                            <option value="{{ $value }}" @selected($type === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('type') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="kabupaten" class="label">Kabupaten / kota</label>
                    <input id="kabupaten" name="kabupaten" value="{{ old('kabupaten', $partner->kabupaten) }}" class="input @error('kabupaten') input-error @enderror">
                    @error('kabupaten') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="phone" class="label">Telepon / WhatsApp</label>
                    <input id="phone" name="phone" inputmode="tel" value="{{ old('phone', $partner->phone) }}" class="input @error('phone') input-error @enderror">
                    @error('phone') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="address" class="label">Alamat</label>
                    <input id="address" name="address" value="{{ old('address', $partner->address) }}" class="input @error('address') input-error @enderror">
                    @error('address') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2" data-only="kendaraan" @if ($type !== 'kendaraan') hidden @endif>
                    <label for="vehicle_info" class="label">Info armada</label>
                    <input id="vehicle_info" name="vehicle_info" value="{{ old('vehicle_info', $partner->vehicle_info) }}" placeholder="Jip 4x4 Hardtop, 4 unit" class="input">
                </div>
                <div class="sm:col-span-2" data-only="guide" @if ($type !== 'guide') hidden @endif>
                    <label for="languages" class="label">Bahasa yang dikuasai</label>
                    <input id="languages" name="languages" value="{{ old('languages', $partner->languages) }}" placeholder="Indonesia, Inggris" class="input">
                </div>
                <div class="sm:col-span-2" data-only="penginapan" @if ($type !== 'penginapan') hidden @endif>
                    <label for="accommodation_id" class="label">Penginapan di website</label>
                    <select id="accommodation_id" name="accommodation_id" class="input @error('accommodation_id') input-error @enderror">
                        <option value="">Pilih penginapan…</option>
                        @foreach ($accommodations as $a)
                            <option value="{{ $a->id }}" @selected((string) old('accommodation_id', $partner->accommodation_id) === (string) $a->id)>{{ $a->name }} · {{ $a->kabupaten }}</option>
                        @endforeach
                    </select>
                    @error('accommodation_id') <p class="error-text">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card space-y-4 p-5 sm:p-6">
                <h3 class="font-semibold text-slate-900">Akun login mitra</h3>
                <div>
                    <label for="email" class="label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $partner->user?->email) }}" class="input @error('email') input-error @enderror">
                    @error('email') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password" class="label">Password {{ $partner->exists ? '(kosongkan jika tidak diganti)' : '' }}</label>
                    <input id="password" type="password" name="password" autocomplete="new-password" class="input @error('password') input-error @enderror">
                    @error('password') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $partner->is_active)) class="size-4 rounded border-slate-300 text-brand-600">
                    Mitra aktif (bisa menerima tugas)
                </label>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.partners.index') }}" class="btn btn-secondary flex-1">Batal</a>
                <button class="btn btn-primary flex-1">Simpan</button>
            </div>
        </div>
    </form>

    {{-- Tampilkan kolom khusus sesuai jenis mitra. --}}
    <script>
        document.querySelector('[data-partner-type]').addEventListener('change', (e) => {
            document.querySelectorAll('[data-only]').forEach((el) => { el.hidden = el.dataset.only !== e.target.value; });
        });
    </script>
@endsection

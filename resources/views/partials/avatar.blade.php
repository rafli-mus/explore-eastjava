{{-- @include('partials.avatar', ['user' => $user, 'size' => 'size-9']) --}}
@if ($user->avatar)
    <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="{{ $size ?? 'size-9' }} shrink-0 rounded-full object-cover ring-2 ring-white">
@else
    @php
        $palette = ['bg-brand-100 text-brand-800', 'bg-sky-100 text-sky-800', 'bg-amber-100 text-amber-800', 'bg-violet-100 text-violet-800', 'bg-rose-100 text-rose-800', 'bg-teal-100 text-teal-800'];
        $color = $palette[$user->id % count($palette)];
    @endphp
    <span class="{{ $size ?? 'size-9' }} {{ $color }} grid shrink-0 place-items-center rounded-full text-xs font-bold ring-2 ring-white">{{ $user->initials() }}</span>
@endif

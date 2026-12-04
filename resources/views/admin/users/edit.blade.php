@extends('layouts.panel')

@section('title', 'Edit Pengguna')

@section('content')
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="card mx-auto max-w-3xl space-y-5 p-6" novalidate>
        @method('PUT')
        <h2 class="page-title">Edit {{ $user->name }}</h2>
        @include('admin.users._form')
    </form>
@endsection

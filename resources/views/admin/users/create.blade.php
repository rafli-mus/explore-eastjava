@extends('layouts.panel')

@section('title', 'Tambah Pengguna')

@section('content')
    <form method="POST" action="{{ route('admin.users.store') }}" class="card mx-auto max-w-3xl space-y-5 p-6" novalidate>
        <h2 class="page-title">Tambah Pengguna</h2>
        @include('admin.users._form')
    </form>
@endsection

@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">Manajemen User</p>
        <h2 class="mt-1 text-2xl font-bold">Tambah User</h2>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <form method="POST" action="{{ route('super-admin.users.store') }}">
            @include('super-admin.users._form')
        </form>
    </div>
@endsection

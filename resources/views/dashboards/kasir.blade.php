@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">Dashboard</p>
        <h2 class="mt-1 text-2xl font-bold">Kasir</h2>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Transaksi</p>
            <p class="mt-3 text-2xl font-bold">Buka Kasir</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Shift</p>
            <p class="mt-3 text-2xl font-bold">Aktif</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Antrian</p>
            <p class="mt-3 text-2xl font-bold">Normal</p>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">Dashboard</p>
        <h2 class="mt-1 text-2xl font-bold">Staff Gudang</h2>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Stok Barang</p>
            <p class="mt-3 text-2xl font-bold">Terpantau</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Barang Masuk</p>
            <p class="mt-3 text-2xl font-bold">Siap Input</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Opname</p>
            <p class="mt-3 text-2xl font-bold">Tersedia</p>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">Dashboard</p>
        <h2 class="mt-1 text-2xl font-bold">Owner</h2>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Ringkasan Penjualan</p>
            <p class="mt-3 text-2xl font-bold">Siap dipakai</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Performa Cabang</p>
            <p class="mt-3 text-2xl font-bold">Terkontrol</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Laporan</p>
            <p class="mt-3 text-2xl font-bold">Terpusat</p>
            <a href="{{ route('owner.reports.sales') }}" class="mt-4 inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-3 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                <i class="ri-file-chart-line"></i>
                Buka Sales Reports
            </a>
        </div>
    </div>
@endsection

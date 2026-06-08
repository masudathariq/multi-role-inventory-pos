@extends('layouts.app')

@section('content')
<div class="p-4 md:p-6 space-y-6 max-w-full overflow-x-hidden bg-gradient-to-br from-emerald-50/30 to-white">

    {{-- HEADER SECTION --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <div class="flex items-center gap-2">
                <div class="h-7 w-1 rounded-full bg-emerald-500"></div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Manajemen Pembelian</p>
            </div>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-gray-900">Pembelian</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola pembelian barang dari supplier</p>
        </div>
        <div>
            @php $prefix = str_replace('_', '-', auth()->user()->role ?? 'super_admin'); @endphp
            <a href="{{ route($prefix . '.purchases.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Buat Pembelian
            </a>
        </div>
    </div>

    {{-- SUCCESS ALERT --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- FILTER AREA --}}
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
        <form method="GET" class="border-b border-gray-100 bg-gray-50/30 p-4 md:p-5">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 items-end">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-gray-500 uppercase tracking-wide">Cari</label>
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" />
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="No. invoice, supplier..."
                               class="w-full rounded-xl border border-gray-200 bg-white py-2 pl-10 pr-3 text-sm text-gray-900 placeholder-gray-400 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300 transition">
                    </div>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-gray-500 uppercase tracking-wide">Supplier</label>
                    <select name="supplier_id"
                            class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300 transition">
                        <option value="">Semua Supplier</option>
                        @php
                            // Asumsikan variabel $suppliers tersedia dari controller
                            $suppliers = $suppliers ?? collect();
                        @endphp
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->supplier_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z" />
                        </svg>
                        Filter
                    </button>
                </div>
                @if(request()->hasAny(['search', 'supplier_id']))
                    <div>
                        <a href="{{ route($prefix . '.purchases.index') }}"
                           class="inline-flex w-full items-center justify-center rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                            Reset
                        </a>
                    </div>
                @endif
            </div>
        </form>

        {{-- TABLE CARD --}}
        <div class="overflow-hidden">
            <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3.5 bg-white">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-semibold text-gray-900">Daftar Pembelian</span>
                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                        {{ $purchases->total() }} item
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full table-auto text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50/80 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            <th class="px-4 py-3 text-left">No. Invoice</th>
                            <th class="px-4 py-3 text-left">Supplier</th>
                            <th class="px-4 py-3 text-left">Total</th>
                            <th class="px-4 py-3 text-left">Tanggal</th>
                            <th class="px-4 py-3 text-left">Dibuat Oleh</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($purchases as $purchase)
                            <tr class="hover:bg-emerald-50/30 transition-colors duration-150">
                                {{-- INVOICE --}}
                                <td class="px-4 py-3 align-top">
                                    <span class="text-sm font-semibold text-gray-800">{{ $purchase->invoice_number }}</span>
                                </td>

                                {{-- SUPPLIER --}}
                                <td class="px-4 py-3 align-top">
                                    <div class="flex items-center gap-2">
                                        <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-emerald-100 to-emerald-50 text-xs font-bold text-emerald-700 shadow-sm">
                                            {{ strtoupper(substr($purchase->supplier->supplier_name ?? 'S', 0, 2)) }}
                                        </div>
                                        <span class="text-sm text-gray-700">{{ $purchase->supplier->supplier_name ?? '-' }}</span>
                                    </div>
                                </td>

                                {{-- TOTAL --}}
                                <td class="px-4 py-3 align-top">
                                    <span class="text-sm font-semibold text-gray-800">Rp {{ number_format($purchase->total_amount) }}</span>
                                </td>

                                {{-- TANGGAL --}}
                                <td class="px-4 py-3 align-top whitespace-nowrap">
                                    <div class="text-sm text-gray-700">{{ \Carbon\Carbon::parse($purchase->purchase_date)->translatedFormat('d M Y') }}</div>
                                    <div class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($purchase->purchase_date)->diffForHumans() }}</div>
                                </td>

                                {{-- USER --}}
                                <td class="px-4 py-3 align-top">
                                    <div class="flex items-center gap-2">
                                        <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-emerald-100 to-emerald-50 text-xs font-bold text-emerald-700 shadow-sm">
                                            {{ strtoupper(substr($purchase->user->name ?? 'S', 0, 2)) }}
                                        </div>
                                        <span class="text-sm text-gray-700">{{ $purchase->user->name ?? '-' }}</span>
                                    </div>
                                </td>

                                {{-- AKSI --}}
                                <td class="px-4 py-3 align-top text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route($prefix . '.purchases.show', $purchase->id) }}"
                                           class="rounded-lg border border-gray-200 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-600 transition hover:bg-gray-50">
                                            Lihat
                                        </a>
                                        <form action="{{ route($prefix . '.purchases.destroy', $purchase->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus data pembelian ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-100">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="rounded-full bg-emerald-50 p-3">
                                            <svg class="h-8 w-8 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7l9 4 9-4-9-4-9 4zm0 5l9 4 9-4m-9 4v6" />
                                            </svg>
                                        </div>
                                        <p class="mt-3 text-base font-medium text-gray-700">Belum ada data pembelian</p>
                                        <p class="mt-1 text-sm text-gray-400">Buat pembelian baru untuk memulai</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if($purchases->hasPages())
                <div class="border-t border-gray-100 bg-gray-50/30 px-4 py-3">
                    {{ $purchases->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
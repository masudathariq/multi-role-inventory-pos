@extends('layouts.app')

@section('content')
    <div class="p-4 md:p-6 space-y-6 max-w-full overflow-x-hidden bg-gradient-to-br from-emerald-50/30 to-white">

        {{-- HEADER SECTION --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <div class="h-7 w-1 rounded-full bg-emerald-500"></div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Laporan & Analitik</p>
                </div>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-gray-900">Laporan Usaha</h1>
                <p class="mt-1 text-sm text-gray-500">Ringkasan penjualan, pembelian, stok barang, dan performa usaha</p>
            </div>
            <div class="flex items-center gap-2">
                <div class="text-xs text-gray-400 bg-white px-3 py-1.5 rounded-full shadow-sm border border-gray-100">
                    Periode:
                    {{ request('start_date') ? \Carbon\Carbon::parse(request('start_date'))->translatedFormat('d M Y') : 'Mulai' }}
                    -
                    {{ request('end_date') ? \Carbon\Carbon::parse(request('end_date'))->translatedFormat('d M Y') : 'Sekarang' }}
                </div>
            </div>
        </div>

        {{-- FILTER AREA --}}
        <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
            <form method="GET" class="border-b border-gray-100 bg-gray-50/30 p-4 md:p-5">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 items-end">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-gray-500 uppercase tracking-wide">Tanggal
                            Awal</label>
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <input type="date" name="start_date" value="{{ request('start_date') }}"
                                class="w-full rounded-xl border border-gray-200 bg-white py-2 pl-10 pr-3 text-sm text-gray-900 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300 transition">
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-gray-500 uppercase tracking-wide">Tanggal
                            Akhir</label>
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <input type="date" name="end_date" value="{{ request('end_date') }}"
                                class="w-full rounded-xl border border-gray-200 bg-white py-2 pl-10 pr-3 text-sm text-gray-900 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300 transition">
                        </div>
                    </div>
                    <div>
                        <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z" />
                            </svg>
                            Tampilkan Laporan
                        </button>
                    </div>
                    @if (request()->hasAny(['start_date', 'end_date']))
                        <div>
                            <a href="{{ route(str_replace('_', '-', auth()->user()->role) . '.reports.sales') }}"
                                class="inline-flex w-full items-center justify-center rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                                Reset
                            </a>
                        </div>
                    @endif
                </div>
            </form>

            {{-- KARTU RINGKASAN MODERN --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-4">
                @php
                    $summaryCards = [
                        [
                            'label' => 'Total Penjualan',
                            'value' => $totalSales,
                            'is_money' => true,
                            'icon' =>
                                'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                            'color' => 'emerald',
                        ],
                        [
                            'label' => 'Total Pembelian',
                            'value' => $totalPurchases,
                            'is_money' => true,
                            'icon' => 'M3 7l9 4 9-4-9-4-9 4zm0 5l9 4 9-4m-9 4v6',
                            'color' => 'red',
                        ],
                        [
                            'label' => 'Estimasi Laba',
                            'value' => $profit,
                            'is_money' => true,
                            'icon' =>
                                'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                            'color' => 'blue',
                        ],
                        [
                            'label' => 'Jumlah Transaksi',
                            'value' => $totalTransactions,
                            'is_money' => false,
                            'icon' =>
                                'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
                            'color' => 'gray',
                        ],
                    ];
                @endphp
                @foreach ($summaryCards as $card)
                    <div
                        class="group relative overflow-hidden rounded-2xl bg-white p-5 shadow-sm transition-all hover:shadow-md border border-gray-100">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-gray-400">{{ $card['label'] }}
                                </p>
                                <p class="mt-2 text-2xl font-bold text-gray-900">
                                    @if ($card['is_money'])
                                        Rp {{ number_format($card['value']) }}
                                    @else
                                        {{ number_format($card['value']) }}
                                    @endif
                                </p>
                                <p class="mt-1 text-xs text-gray-400">Periode dipilih</p>
                            </div>
                            <div class="rounded-xl bg-{{ $card['color'] }}-50 p-2 text-{{ $card['color'] }}-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="{{ $card['icon'] }}" />
                                </svg>
                            </div>
                        </div>
                        <div
                            class="absolute bottom-0 left-0 h-1 w-0 bg-{{ $card['color'] }}-500 transition-all duration-300 group-hover:w-full">
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- PRODUK TERLARIS & STOK MENIPIS --}}
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-4 p-4 pt-0">
                {{-- PRODUK TERLARIS --}}
                <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                    <div class="px-4 py-3 border-b border-gray-100 bg-gray-50/50">
                        <div class="flex items-center gap-2">
                            <div class="rounded-lg bg-emerald-100 p-1.5">
                                <svg class="h-4 w-4 text-emerald-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-gray-900">Produk Terlaris</p>
                        </div>
                        <p class="text-xs text-gray-400 mt-0.5 ml-7">Berdasarkan jumlah terjual pada periode ini</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full table-auto text-sm">
                            <thead>
                                <tr
                                    class="border-b border-gray-100 bg-gray-50/30 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    <th class="px-4 py-2.5">Nama Produk</th>
                                    <th class="px-4 py-2.5">Terjual</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($topProducts as $index => $item)
                                    <tr class="hover:bg-emerald-50/30 transition-colors duration-150">
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-2.5">
                                                <span
                                                    class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-xs font-bold text-emerald-700">
                                                    {{ $index + 1 }}
                                                </span>
                                                <span
                                                    class="text-sm font-medium text-gray-800">{{ $item->product->product_name ?? '-' }}</span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span
                                                class="text-sm font-semibold text-emerald-700">{{ number_format($item->total_qty) }}</span>
                                            <span class="text-xs text-gray-400 ml-1">unit</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="px-4 py-12 text-center text-sm text-gray-400">Belum ada
                                            data penjualan</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- STOK MENIPIS --}}
                <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                    <div class="px-4 py-3 border-b border-gray-100 bg-gray-50/50">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <div class="rounded-lg bg-red-100 p-1.5">
                                    <svg class="h-4 w-4 text-red-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                                    </svg>
                                </div>
                                <p class="text-sm font-semibold text-gray-900">Produk Stok Menipis</p>
                            </div>
                            <span class="rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-600">
                                {{ $lowStockProducts->count() }} produk
                            </span>
                        </div>
                        <p class="text-xs text-gray-400 mt-0.5 ml-7">Produk yang perlu segera direstok</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full table-auto text-sm">
                            <thead>
                                <tr
                                    class="border-b border-gray-100 bg-gray-50/30 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    <th class="px-4 py-2.5">Nama Produk</th>
                                    <th class="px-4 py-2.5">Sisa Stok</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($lowStockProducts as $product)
                                    <tr class="hover:bg-emerald-50/30 transition-colors duration-150">
                                        <td class="px-4 py-3 text-sm font-medium text-gray-800">
                                            {{ $product->product_name }}</td>
                                        <td class="px-4 py-3">
                                            <span
                                                class="inline-flex rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-600">
                                                {{ $product->stock }} unit
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="px-4 py-12 text-center text-sm text-gray-400">Tidak ada
                                            produk dengan stok menipis</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- KINERJA KASIR --}}
            <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm m-4 mt-0">
                <div class="px-4 py-3 border-b border-gray-100 bg-gray-50/50">
                    <div class="flex items-center gap-2">
                        <div class="rounded-lg bg-emerald-100 p-1.5">
                            <svg class="h-4 w-4 text-emerald-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-gray-900">Kinerja Kasir</p>
                    </div>
                    <p class="text-xs text-gray-400 mt-0.5 ml-7">Jumlah transaksi dan total penjualan per kasir pada
                        periode ini</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full table-auto text-sm">
                        <thead>
                            <tr
                                class="border-b border-gray-100 bg-gray-50/30 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                <th class="px-4 py-2.5">Nama Kasir</th>
                                <th class="px-4 py-2.5">Jumlah Transaksi</th>
                                <th class="px-4 py-2.5">Total Penjualan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($cashierPerformance as $cashier)
                                <tr class="hover:bg-emerald-50/30 transition-colors duration-150">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2.5">
                                            <div
                                                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-emerald-100 to-emerald-50 text-xs font-bold text-emerald-700 shadow-sm">
                                                {{ strtoupper(substr($cashier->user->name ?? 'K', 0, 2)) }}
                                            </div>
                                            <span
                                                class="text-sm font-medium text-gray-800">{{ $cashier->user->name ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        {{ number_format($cashier->total_transactions) }} transaksi
                                    </td>
                                    <td class="px-4 py-3 text-sm font-semibold text-emerald-700">
                                        Rp {{ number_format($cashier->total_sales) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-12 text-center text-sm text-gray-400">Belum ada data
                                        kinerja kasir</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
@endsection

@extends('layouts.app')

@section('content')
<div class="p-4 md:p-6 space-y-6 max-w-full overflow-x-hidden bg-gradient-to-br from-emerald-50/30 to-white">

    {{-- HEADER SECTION --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <div class="flex items-center gap-2">
                <div class="h-7 w-1 rounded-full bg-emerald-500"></div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Analitik & Statistik</p>
            </div>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-gray-900">Dashboard Analitik</h1>
            <p class="mt-1 text-sm text-gray-500">Statistik bisnis dan performa terkini</p>
        </div>
        <div class="flex items-center gap-2">
            <div class="text-xs text-gray-400 bg-white px-3 py-1.5 rounded-full shadow-sm border border-gray-100">
                Update: {{ now()->translatedFormat('d M Y H:i') }}
            </div>
        </div>
    </div>

    {{-- KARTU STATISTIK MODERN --}}
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-4">
        @php
            $statsCards = [
                ['label' => 'Total Penjualan', 'value' => 'Rp ' . number_format($totalSales), 'sub' => 'Semua waktu', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'color' => 'emerald'],
                ['label' => 'Total Pembelian', 'value' => 'Rp ' . number_format($totalPurchases), 'sub' => 'Semua waktu', 'icon' => 'M3 7l9 4 9-4-9-4-9 4zm0 5l9 4 9-4m-9 4v6', 'color' => 'red'],
                ['label' => 'Transaksi', 'value' => number_format($totalTransactions), 'sub' => 'Total transaksi', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'color' => 'blue'],
                ['label' => 'Total Produk', 'value' => number_format($totalProducts), 'sub' => 'Produk aktif', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'color' => 'gray'],
                ['label' => 'Pendapatan Hari Ini', 'value' => 'Rp ' . number_format($todaySales), 'sub' => 'Hari ini', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'amber'],
            ];
        @endphp
        @foreach($statsCards as $card)
            <div class="group relative overflow-hidden rounded-2xl bg-white p-5 shadow-sm transition-all hover:shadow-md border border-gray-100">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">{{ $card['label'] }}</p>
                        <p class="mt-2 text-xl font-bold text-gray-900">{{ $card['value'] }}</p>
                        <p class="mt-1 text-xs text-gray-400">{{ $card['sub'] }}</p>
                    </div>
                    <div class="rounded-xl bg-{{ $card['color'] }}-50 p-2 text-{{ $card['color'] }}-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $card['icon'] }}" />
                        </svg>
                    </div>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-0 bg-{{ $card['color'] }}-500 transition-all duration-300 group-hover:w-full"></div>
            </div>
        @endforeach
    </div>

    {{-- GRAFIK + PRODUK TERLARIS --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
        {{-- GRAFIK --}}
        <div class="xl:col-span-2 rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100 bg-gray-50/30">
                <div>
                    <p class="text-sm font-semibold text-gray-900">Grafik Penjualan & Pembelian</p>
                    <p class="text-xs text-gray-400 mt-0.5">Perbandingan bulanan tahun ini</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="flex items-center gap-1.5 text-xs font-medium text-emerald-700">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 inline-block"></span> Penjualan
                    </span>
                    <span class="flex items-center gap-1.5 text-xs font-medium text-red-600">
                        <span class="w-2.5 h-2.5 rounded-full bg-red-600 inline-block"></span> Pembelian
                    </span>
                </div>
            </div>
            <div class="p-4">
                <div id="salesChart"></div>
            </div>
        </div>

        {{-- PRODUK TERLARIS --}}
        <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-100 bg-gray-50/30">
                <div class="flex items-center gap-2">
                    <div class="rounded-lg bg-emerald-100 p-1.5">
                        <svg class="h-4 w-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                    <p class="text-sm font-semibold text-gray-900">Produk Terlaris</p>
                </div>
                <p class="text-xs text-gray-400 mt-0.5 ml-7">Berdasarkan jumlah terjual</p>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($topProducts as $index => $item)
                    <div class="flex items-center justify-between px-4 py-3 hover:bg-emerald-50/30 transition-colors duration-150">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-emerald-50 text-xs font-bold text-emerald-700">
                                {{ $index + 1 }}
                            </span>
                            <div>
                                <p class="text-sm font-medium text-gray-800">{{ $item->product->product_name ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-emerald-700">{{ number_format($item->total_qty) }}</p>
                            <p class="text-xs text-gray-400">terjual</p>
                        </div>
                    </div>
                @empty
                    <div class="px-4 py-10 text-center text-sm text-gray-400">Belum ada data</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- STOK MENIPIS --}}
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100 bg-gray-50/30">
            <div class="flex items-center gap-2">
                <div class="rounded-lg bg-red-100 p-1.5">
                    <svg class="h-4 w-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900">Peringatan Stok Menipis</p>
                    <p class="text-xs text-gray-400 mt-0.5">Produk yang perlu segera direstok</p>
                </div>
            </div>
            <span class="rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-600">
                {{ $lowStockProducts->count() }} produk
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full table-auto text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/30 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                        <th class="px-4 py-2.5">Produk</th>
                        <th class="px-4 py-2.5">Stok Tersisa</th>
                        <th class="px-4 py-2.5">Stok Minimum</th>
                        <th class="px-4 py-2.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($lowStockProducts as $product)
                        <tr class="hover:bg-emerald-50/30 transition-colors duration-150">
                            <td class="px-4 py-3 text-sm font-medium text-gray-800">{{ $product->product_name }}</td>
                            <td class="px-4 py-3 text-sm font-semibold text-red-600">{{ $product->stock }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $product->min_stock }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-600">
                                    Stok Menipis
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-12 text-center text-sm text-gray-400">Semua stok dalam kondisi aman</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- APEXCHART --}}
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var options = {
            chart: { type: 'area', height: 260, toolbar: { show: false }, animations: { enabled: true, easing: 'easeinout', speed: 500 } },
            series: [
                { name: 'Penjualan', data: @json($monthlySales) },
                { name: 'Pembelian', data: @json($monthlyPurchases) }
            ],
            xaxis: {
                categories: @json($months),
                labels: { style: { fontSize: '11px', colors: '#9ca3af', fontWeight: 500 } },
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                labels: {
                    style: { fontSize: '11px', colors: '#9ca3af' },
                    formatter: function(v) { return 'Rp ' + new Intl.NumberFormat('id').format(v); }
                }
            },
            colors: ['#059669', '#dc2626'],
            stroke: { curve: 'smooth', width: 2.5 },
            fill: {
                type: 'gradient',
                gradient: {
                    opacityFrom: 0.25,
                    opacityTo: 0.02,
                    stops: [0, 90, 100]
                }
            },
            dataLabels: { enabled: false },
            legend: { show: false },
            grid: { borderColor: '#f3f4f6', strokeDashArray: 4, yaxis: { lines: { show: true } }, xaxis: { lines: { show: false } } },
            tooltip: { y: { formatter: function(v) { return 'Rp ' + new Intl.NumberFormat('id').format(v); } } }
        };
        var chart = new ApexCharts(document.querySelector("#salesChart"), options);
        chart.render();
    });
</script>
@endsection
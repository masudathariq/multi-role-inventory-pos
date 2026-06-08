@extends('layouts.app')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-emerald-600">Sales Reports</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Laporan Penjualan</h1>
                <p class="mt-1 text-sm text-slate-500">Laporan harian, bulanan, filter tanggal, dan statistik transaksi.</p>
            </div>
            <div class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-500 shadow-sm">
                Periode {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} -
                {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}
            </div>
        </div>

        <form method="GET" action="{{ route('owner.reports.sales') }}" class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <div class="grid gap-3 md:grid-cols-[1fr_1fr_auto_auto] md:items-end">
                <div>
                    <label for="start_date" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal Awal</label>
                    <input id="start_date" type="date" name="start_date" value="{{ $startDate }}"
                        class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="end_date" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal Akhir</label>
                    <input id="end_date" type="date" name="end_date" value="{{ $endDate }}"
                        class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                </div>
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                    <i class="ri-filter-3-line"></i>
                    Filter
                </button>
                <a href="{{ route('owner.reports.sales') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    <i class="ri-refresh-line"></i>
                    Reset
                </a>
            </div>
        </form>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total Penjualan</p>
                <p class="mt-3 text-2xl font-bold text-slate-900">Rp {{ number_format($totalSales, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-slate-400">Periode terfilter</p>
            </div>
            <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Jumlah Transaksi</p>
                <p class="mt-3 text-2xl font-bold text-slate-900">{{ number_format($totalTransactions, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-slate-400">Periode terfilter</p>
            </div>
            <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Rata-rata Transaksi</p>
                <p class="mt-3 text-2xl font-bold text-emerald-700">Rp {{ number_format($transactionStats['average_transaction'], 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-slate-400">Nilai rata-rata per invoice</p>
            </div>
            <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Transaksi Tertinggi</p>
                <p class="mt-3 text-2xl font-bold text-slate-900">Rp {{ number_format($transactionStats['highest_transaction'], 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-slate-400">Dalam periode terfilter</p>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <i class="ri-calendar-check-line text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-900">Laporan Hari Ini</p>
                        <p class="text-xs text-slate-500">{{ now()->translatedFormat('d M Y') }}</p>
                    </div>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-3">
                    <div>
                        <p class="text-xs text-slate-500">Penjualan</p>
                        <p class="mt-1 text-xl font-bold text-slate-900">Rp {{ number_format($transactionStats['today_sales'], 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Transaksi</p>
                        <p class="mt-1 text-xl font-bold text-slate-900">{{ number_format($transactionStats['today_transactions'], 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
            <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-sky-50 text-sky-600">
                        <i class="ri-calendar-2-line text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-900">Laporan Bulan Ini</p>
                        <p class="text-xs text-slate-500">{{ now()->translatedFormat('F Y') }}</p>
                    </div>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-3">
                    <div>
                        <p class="text-xs text-slate-500">Penjualan</p>
                        <p class="mt-1 text-xl font-bold text-slate-900">Rp {{ number_format($transactionStats['month_sales'], 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Transaksi</p>
                        <p class="mt-1 text-xl font-bold text-slate-900">{{ number_format($transactionStats['month_transactions'], 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid gap-4 xl:grid-cols-2">
            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-4 py-3">
                    <p class="text-sm font-semibold text-slate-900">Laporan Harian</p>
                    <p class="text-xs text-slate-500">Ringkasan transaksi per tanggal.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Transaksi</th>
                                <th class="px-4 py-3">Penjualan</th>
                                <th class="px-4 py-3">Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($dailyReports as $report)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-slate-800">{{ \Carbon\Carbon::parse($report->sale_date)->translatedFormat('d M Y') }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ number_format($report->total_transactions, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 font-semibold text-emerald-700">Rp {{ number_format($report->total_sales, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-slate-600">Rp {{ number_format($report->average_transaction, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada penjualan pada periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-4 py-3">
                    <p class="text-sm font-semibold text-slate-900">Laporan Bulanan</p>
                    <p class="text-xs text-slate-500">Ringkasan transaksi per bulan.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Bulan</th>
                                <th class="px-4 py-3">Transaksi</th>
                                <th class="px-4 py-3">Penjualan</th>
                                <th class="px-4 py-3">Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($monthlyReports as $report)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-slate-800">{{ $report->period_label }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ number_format($report->total_transactions, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 font-semibold text-emerald-700">Rp {{ number_format($report->total_sales, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-slate-600">Rp {{ number_format($report->average_transaction, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada penjualan bulanan pada periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="grid gap-4 xl:grid-cols-2">
            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-4 py-3">
                    <p class="text-sm font-semibold text-slate-900">Produk Terlaris</p>
                    <p class="text-xs text-slate-500">Berdasarkan penjualan pada periode terfilter.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Produk</th>
                                <th class="px-4 py-3">Terjual</th>
                                <th class="px-4 py-3">Penjualan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($topProducts as $item)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-slate-800">{{ $item->product->product_name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ number_format($item->total_quantity, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 font-semibold text-emerald-700">Rp {{ number_format($item->total_sales, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada produk terjual pada periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-4 py-3">
                    <p class="text-sm font-semibold text-slate-900">Transaksi Terbaru</p>
                    <p class="text-xs text-slate-500">Invoice terakhir pada periode terfilter.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Invoice</th>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Kasir</th>
                                <th class="px-4 py-3">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($recentTransactions as $sale)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-slate-800">{{ $sale->invoice_number }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ \Carbon\Carbon::parse($sale->sale_date)->translatedFormat('d M Y') }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $sale->user->name ?? '-' }}</td>
                                    <td class="px-4 py-3 font-semibold text-emerald-700">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada transaksi pada periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

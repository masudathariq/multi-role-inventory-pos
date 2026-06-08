@extends('layouts.app')

@section('content')
@php
    $roleLabels = [
        'super_admin' => 'Super Admin',
        'owner' => 'Owner',
        'kasir' => 'Kasir',
        'staff_gudang' => 'Staff Gudang',
    ];

    $actionStyles = [
        'Create' => 'bg-emerald-100 text-emerald-700',
        'Update' => 'bg-amber-100 text-amber-700',
        'Delete' => 'bg-rose-100 text-rose-700',
    ];
@endphp

<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-emerald-600">Dashboard</p>
            <h1 class="mt-1 text-3xl font-bold text-slate-900">Super Admin</h1>
            <p class="mt-1 text-sm text-slate-500">
                Ringkasan penjualan, transaksi, stok, dan aktivitas sistem.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('super-admin.reports.sales') }}" class="inline-flex items-center justify-center rounded-lg border border-emerald-200 bg-white px-4 py-2 text-sm font-semibold text-emerald-700 hover:bg-emerald-50 transition">
                Laporan
            </a>
            <a href="{{ route('super-admin.pos.index') }}" class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-bold text-white hover:bg-emerald-700 shadow-sm transition">
                Buka POS
            </a>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="group relative overflow-hidden rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition-all hover:shadow-md">
            <p class="text-sm font-medium text-slate-500">Total Pendapatan</p>
            <p class="mt-3 text-2xl font-bold text-emerald-700">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-400">Akumulasi seluruh penjualan</p>
            <div class="absolute bottom-0 left-0 h-1 w-0 bg-emerald-500 transition-all duration-300 group-hover:w-full"></div>
        </div>

        <div class="group relative overflow-hidden rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition-all hover:shadow-md">
            <p class="text-sm font-medium text-slate-500">Pendapatan Hari Ini</p>
            <p class="mt-3 text-2xl font-bold text-slate-900">Rp {{ number_format($salesStats['todayRevenue'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-400">{{ number_format($salesStats['todayTransactions']) }} transaksi hari ini</p>
            <div class="absolute bottom-0 left-0 h-1 w-0 bg-emerald-500 transition-all duration-300 group-hover:w-full"></div>
        </div>

        <div class="group relative overflow-hidden rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition-all hover:shadow-md">
            <p class="text-sm font-medium text-slate-500">Pendapatan Bulan Ini</p>
            <p class="mt-3 text-2xl font-bold text-emerald-700">Rp {{ number_format($salesStats['monthRevenue'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-400">Periode {{ now()->format('F Y') }}</p>
            <div class="absolute bottom-0 left-0 h-1 w-0 bg-emerald-500 transition-all duration-300 group-hover:w-full"></div>
        </div>

        <div class="group relative overflow-hidden rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition-all hover:shadow-md">
            <p class="text-sm font-medium text-slate-500">Total Transaksi</p>
            <p class="mt-3 text-2xl font-bold text-slate-900">{{ number_format($salesStats['totalTransactions']) }}</p>
            <p class="mt-1 text-xs text-slate-400">Rata-rata Rp {{ number_format($salesStats['averageTransaction'], 0, ',', '.') }}</p>
            <div class="absolute bottom-0 left-0 h-1 w-0 bg-emerald-500 transition-all duration-300 group-hover:w-full"></div>
        </div>
    </div>

    <div class="grid gap-4 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
            <div class="mb-4 flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 class="font-bold text-slate-900">Grafik Transaksi</h2>
                    <p class="text-sm text-slate-500">Jumlah transaksi dan pendapatan 7 hari terakhir.</p>
                </div>
                <span class="text-xs font-medium text-slate-400">Update {{ $generatedAt->format('d M Y H:i') }}</span>
            </div>
            <div id="transactionChart" class="min-h-[285px]"></div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-4">
                <h2 class="font-bold text-slate-900">Statistik User</h2>
                <p class="text-sm text-slate-500">Distribusi akun berdasarkan role.</p>
            </div>

            <div class="space-y-3">
                <div class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2">
                    <span class="text-sm font-medium text-slate-600">Total User</span>
                    <span class="font-bold text-slate-900">{{ number_format($totalUsers) }}</span>
                </div>

                @foreach ($roleLabels as $role => $label)
                    <div>
                        <div class="mb-1 flex items-center justify-between text-sm">
                            <span class="text-slate-600">{{ $label }}</span>
                            <span class="font-semibold text-slate-900">{{ $roleCounts[$role] ?? 0 }}</span>
                        </div>
                        <div class="h-2 rounded-full bg-slate-100">
                            <div
                                class="h-2 rounded-full bg-emerald-600"
                                style="width: {{ $totalUsers > 0 ? min(100, (($roleCounts[$role] ?? 0) / $totalUsers) * 100) : 0 }}%"
                            ></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid gap-4 xl:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="font-bold text-slate-900">Produk Terlaris</h2>
                <p class="text-sm text-slate-500">Berdasarkan jumlah produk terjual.</p>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($topProducts as $index => $item)
                    <div class="flex items-center justify-between gap-4 px-5 py-4 hover:bg-emerald-50/30 transition-colors duration-150">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-700">
                                {{ $index + 1 }}
                            </span>
                            <div class="min-w-0">
                                <p class="truncate font-semibold text-slate-900">{{ $item->product->product_name ?? 'Produk dihapus' }}</p>
                                <p class="text-xs text-slate-500">Rp {{ number_format($item->total_sales, 0, ',', '.') }} penjualan</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-emerald-700">{{ number_format($item->total_qty) }}</p>
                            <p class="text-xs text-slate-400">terjual</p>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-12 text-center text-sm text-slate-500">Belum ada data penjualan produk.</div>
                @endforelse
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-start justify-between gap-4 border-b border-slate-200 px-5 py-4">
                <div>
                    <h2 class="font-bold text-slate-900">Monitoring Stok Minimum</h2>
                    <p class="text-sm text-slate-500">Produk dengan stok sama atau di bawah minimum.</p>
                </div>
                <a href="{{ route('super-admin.inventories.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                    Inventory
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[560px]">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Produk</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Stok</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Minimum</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($lowStockProducts as $product)
                            <tr>
                                <td class="px-5 py-3 font-semibold text-slate-900">{{ $product->product_name }}</td>
                                <td class="px-5 py-3 text-sm text-rose-700">{{ number_format($product->stock) }} {{ $product->unit }}</td>
                                <td class="px-5 py-3 text-sm text-slate-500">{{ number_format($product->min_stock) }} {{ $product->unit }}</td>
                                <td class="px-5 py-3">
                                    <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                        Perlu Restok
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-12 text-center text-sm text-slate-500">
                                    Semua stok masih berada di atas batas minimum.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-start justify-between gap-4 border-b border-slate-200 px-5 py-4">
            <div>
                <h2 class="font-bold text-slate-900">Aktivitas User Terbaru</h2>
                <p class="text-sm text-slate-500">Aktivitas operasional terbaru dari seluruh modul.</p>
            </div>
            <a href="{{ route('super-admin.activity-logs.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                Lihat Log
            </a>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($recentActivities as $activity)
                <div class="flex flex-col gap-3 px-5 py-4 md:flex-row md:items-start md:justify-between hover:bg-emerald-50/30 transition-colors duration-150">
                    <div class="min-w-0">
                        <div class="mb-1 flex flex-wrap items-center gap-2">
                            <span class="font-semibold text-slate-900">{{ $activity->user->name ?? 'System' }}</span>
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ $activity->module }}</span>
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $actionStyles[$activity->action] ?? 'bg-slate-100 text-slate-700' }}">{{ $activity->action }}</span>
                        </div>
                        <p class="text-sm leading-6 text-slate-600">{{ $activity->description }}</p>
                    </div>
                    <div class="shrink-0 text-sm text-slate-400">
                        {{ $activity->created_at->diffForHumans() }}
                    </div>
                </div>
            @empty
                <div class="px-5 py-12 text-center text-sm text-slate-500">Belum ada aktivitas user yang tercatat.</div>
            @endforelse
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    new ApexCharts(document.querySelector("#transactionChart"), {
        chart: {
            type: 'line',
            height: 285,
            toolbar: { show: false },
            animations: { enabled: false }
        },
        series: [
            { name: 'Transaksi', type: 'column', data: @json($transactionChart['counts']) },
            { name: 'Pendapatan', type: 'line', data: @json($transactionChart['revenue']) }
        ],
        xaxis: {
            categories: @json($transactionChart['labels']),
            labels: { style: { colors: '#64748b', fontSize: '12px' } },
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        yaxis: [
            {
                title: { text: 'Transaksi' },
                labels: { style: { colors: '#64748b' } }
            },
            {
                opposite: true,
                title: { text: 'Pendapatan' },
                labels: {
                    style: { colors: '#64748b' },
                    formatter: value => 'Rp ' + new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(value)
                }
            }
        ],
        colors: ['#3b82f6', '#059669'],
        stroke: { width: [0, 3], curve: 'smooth' },
        plotOptions: { bar: { borderRadius: 4, columnWidth: '42%' } },
        dataLabels: { enabled: false },
        legend: { position: 'top', horizontalAlign: 'right' },
        grid: { borderColor: '#e2e8f0', strokeDashArray: 4 },
        tooltip: {
            y: {
                formatter: (value, { seriesIndex }) => {
                    if (seriesIndex === 1) {
                        return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                    }
                    return new Intl.NumberFormat('id-ID').format(value) + ' transaksi';
                }
            }
        }
    }).render();
</script>
@endsection
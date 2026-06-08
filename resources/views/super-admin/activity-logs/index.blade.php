@extends('layouts.app')

@section('content')

@php
    $actionTranslate = [
        'Create' => 'Tambah Data',
        'Update' => 'Ubah Data',
        'Delete' => 'Hapus Data',
    ];

    $moduleTranslate = [
        'Product'   => 'Produk',
        'Category'  => 'Kategori',
        'Supplier'  => 'Pemasok',
        'Purchase'  => 'Pembelian',
        'Inventory' => 'Stok Barang',
        'POS'       => 'Kasir',
        'User'      => 'Pengguna',
        'Setting'   => 'Pengaturan',
    ];

    $actionStyles = [
        'Create' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'Update' => 'bg-amber-50 text-amber-700 border-amber-200',
        'Delete' => 'bg-red-50 text-red-600 border-red-200',
    ];

    $moduleStyles = [
        'Product'   => 'bg-blue-50 text-blue-700 border-blue-200',
        'Category'  => 'bg-violet-50 text-violet-700 border-violet-200',
        'Supplier'  => 'bg-cyan-50 text-cyan-700 border-cyan-200',
        'Purchase'  => 'bg-teal-50 text-teal-700 border-teal-200',
        'Inventory' => 'bg-orange-50 text-orange-700 border-orange-200',
        'POS'       => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'User'      => 'bg-gray-100 text-gray-600 border-gray-200',
        'Setting'   => 'bg-fuchsia-50 text-fuchsia-700 border-fuchsia-200',
    ];
@endphp

<div class="p-4 md:p-6 space-y-6 max-w-full overflow-x-hidden bg-gradient-to-br from-emerald-50/30 to-white">

    {{-- HEADER SECTION --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <div class="flex items-center gap-2">
                <div class="h-7 w-1 rounded-full bg-emerald-500"></div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Pemantauan Sistem</p>
            </div>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-gray-900">Riwayat Aktivitas</h1>
            <p class="mt-1 text-sm text-gray-500">Catatan seluruh aktivitas pengguna dan perubahan data secara real-time</p>
        </div>
        <div class="flex items-center gap-2">
            <div class="text-xs text-gray-400 bg-white px-3 py-1.5 rounded-full shadow-sm border border-gray-100">
                Terakhir diperbarui: {{ now()->format('d/m/Y H:i') }}
            </div>
        </div>
    </div>

    {{-- STATISTIK CARD MODERN --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @php
            $statsCards = [
                ['label' => 'Total Aktivitas', 'value' => number_format($stats['total']), 'sub' => 'Seluruh data', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'color' => 'emerald'],
                ['label' => 'Hari Ini', 'value' => number_format($stats['today']), 'sub' => 'Aktivitas hari ini', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'color' => 'blue'],
                ['label' => 'Pengguna Aktif', 'value' => number_format($stats['users']), 'sub' => 'Pengguna beraktivitas', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'color' => 'purple'],
                ['label' => 'Jumlah Modul', 'value' => number_format($stats['modules']), 'sub' => 'Modul tercatat', 'icon' => 'M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4', 'color' => 'orange'],
            ];
        @endphp
        @foreach($statsCards as $card)
            <div class="group relative overflow-hidden rounded-2xl bg-white p-5 shadow-sm transition-all hover:shadow-md border border-gray-100">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">{{ $card['label'] }}</p>
                        <p class="mt-2 text-2xl font-bold text-gray-900">{{ $card['value'] }}</p>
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

    {{-- CARD TABEL UTAMA --}}
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">

        {{-- FILTER AREA --}}
        <form method="GET" action="{{ route('super-admin.activity-logs.index') }}" class="border-b border-gray-100 bg-gray-50/30 p-4 md:p-5">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 items-end">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-gray-500 uppercase tracking-wide">Cari Data</label>
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" />
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pengguna, modul, IP, atau aktivitas..."
                            class="w-full rounded-xl border border-gray-200 bg-white py-2 pl-10 pr-3 text-sm text-gray-900 placeholder-gray-400 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300 transition">
                    </div>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-gray-500 uppercase tracking-wide">Modul</label>
                    <select name="module" class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300 transition">
                        <option value="">Semua Modul</option>
                        @foreach($modules as $module)
                            <option value="{{ $module }}" @selected(request('module') === $module)>{{ $moduleTranslate[$module] ?? $module }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-gray-500 uppercase tracking-wide">Jenis Aksi</label>
                    <select name="action" class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300 transition">
                        <option value="">Semua Aksi</option>
                        @foreach($actions as $action)
                            <option value="{{ $action }}" @selected(request('action') === $action)>{{ $actionTranslate[$action] ?? $action }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z" />
                        </svg>
                        Filter
                    </button>
                    @if(request()->hasAny(['search', 'module', 'action']))
                        <a href="{{ route('super-admin.activity-logs.index') }}" class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-50 hover:text-gray-900">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        {{-- TABEL DENGAN DESAIN RAPAT & MODERN --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/80 text-xs font-semibold uppercase tracking-wide text-gray-500">
                        <th class="px-4 py-3 text-left">Waktu</th>
                        <th class="px-4 py-3 text-left">Pengguna</th>
                        <th class="px-4 py-3 text-left">Modul</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                        <th class="px-4 py-3 text-left">Detail Aktivitas</th>
                        <th class="px-4 py-3 text-left">Alamat IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($logs as $log)
                        <tr class="hover:bg-emerald-50/30 transition-colors duration-150">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-800">{{ $log->created_at->translatedFormat('d M Y') }}</div>
                                <div class="text-xs text-gray-400">{{ $log->created_at->format('H:i:s') }}</div>
                                <div class="text-xs text-emerald-500 mt-0.5">{{ $log->created_at->diffForHumans() }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-emerald-100 to-emerald-50 text-xs font-bold text-emerald-700 shadow-sm">
                                        {{ strtoupper(substr($log->user->name ?? 'S', 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-800">{{ $log->user->name ?? 'Sistem' }}</div>
                                        <div class="text-xs text-gray-400">{{ $log->user->username ?? 'Otomatis' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $moduleStyles[$log->module] ?? 'bg-gray-100 text-gray-600 border-gray-200' }}">
                                    {{ $moduleTranslate[$log->module] ?? $log->module }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $actionStyles[$log->action] ?? 'bg-gray-100 text-gray-600 border-gray-200' }}">
                                    {{ $actionTranslate[$log->action] ?? $log->action }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <p class="max-w-xs text-xs leading-relaxed text-gray-600 break-words">{{ $log->description }}</p>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap font-mono text-xs text-gray-500">
                                {{ $log->ip_address ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="rounded-full bg-emerald-50 p-3">
                                        <svg class="h-8 w-8 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>
                                    <p class="mt-3 text-base font-medium text-gray-700">Tidak ada aktivitas ditemukan</p>
                                    <p class="mt-1 text-sm text-gray-400">Coba ubah kata kunci pencarian atau filter yang digunakan</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($logs->hasPages())
            <div class="border-t border-gray-100 bg-gray-50/30 px-4 py-3">
                {{ $logs->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>

@endsection
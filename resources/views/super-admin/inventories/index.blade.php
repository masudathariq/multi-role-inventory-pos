@extends('layouts.app')

@section('content')
<div class="p-4 md:p-6 space-y-6 max-w-full overflow-x-hidden bg-gradient-to-br from-emerald-50/30 to-white">

    {{-- BANNER --}}
    <div class="relative overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-sm">
        <div class="absolute inset-y-0 right-0 w-1/3 bg-gradient-to-l from-emerald-50/50 to-transparent"></div>
        <div class="relative p-4 md:p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <div class="h-6 w-1 rounded-full bg-emerald-500"></div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Pemantauan Stok</p>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900">Riwayat Pergerakan Inventaris</h2>
                    <p class="mt-1 text-sm text-gray-500">Pantau seluruh aktivitas stok masuk, stok keluar, dan penyesuaian barang secara real-time.</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                            Total Catatan : <span class="ml-1 font-semibold">{{ $inventories->total() }}</span>
                        </span>
                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">
                            Inventaris Aktif
                        </span>
                    </div>
                </div>
                <div>
                    @php $prefix = str_replace('_', '-', auth()->user()->role ?? 'super_admin'); @endphp
                    <a href="{{ route($prefix . '.inventories.create') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Pergerakan
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTER AREA --}}
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
        <form method="GET" class="border-b border-gray-100 bg-gray-50/30 p-4 md:p-5">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 items-end">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-gray-500 uppercase tracking-wide">Cari Produk</label>
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" />
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama produk…"
                               class="w-full rounded-xl border border-gray-200 bg-white py-2 pl-10 pr-3 text-sm text-gray-900 placeholder-gray-400 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300 transition">
                    </div>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-gray-500 uppercase tracking-wide">Tipe Pergerakan</label>
                    <select name="type"
                            class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300 transition">
                        <option value="">Semua Tipe</option>
                        <option value="IN" {{ request('type') == 'IN' ? 'selected' : '' }}>Stok Masuk</option>
                        <option value="OUT" {{ request('type') == 'OUT' ? 'selected' : '' }}>Stok Keluar</option>
                        <option value="ADJUSTMENT" {{ request('type') == 'ADJUSTMENT' ? 'selected' : '' }}>Penyesuaian</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z" />
                        </svg>
                        Filter
                    </button>
                </div>
                @if(request()->hasAny(['search', 'type']))
                    <div>
                        <a href="{{ route($prefix . '.inventories.index') }}"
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
                    <span class="text-sm font-semibold text-gray-900">Data Inventaris</span>
                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                        {{ $inventories->total() }} item
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full table-auto text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50/80 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            <th class="px-4 py-3 text-left">Produk</th>
                            <th class="px-4 py-3 text-left">Tipe</th>
                            <th class="px-4 py-3 text-left">Qty</th>
                            <th class="px-4 py-3 text-left">Sebelum</th>
                            <th class="px-4 py-3 text-left">Sesudah</th>
                            <th class="px-4 py-3 text-left">Dicatat Oleh</th>
                            <th class="px-4 py-3 text-left">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($inventories as $inventory)
                            <tr class="hover:bg-emerald-50/30 transition-colors duration-150">
                                {{-- PRODUK --}}
                                <td class="px-4 py-3 align-top">
                                    <div class="font-medium text-gray-800 break-words">
                                        {{ $inventory->product->product_name ?? '-' }}
                                    </div>
                                    <div class="text-xs text-gray-400">ID #{{ $inventory->id }}</div>
                                </td>

                                {{-- TIPE --}}
                                <td class="px-4 py-3 align-top">
                                    @if ($inventory->type == 'IN')
                                        <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Stok Masuk</span>
                                    @elseif($inventory->type == 'OUT')
                                        <span class="inline-flex rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-600">Stok Keluar</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700">Penyesuaian</span>
                                    @endif
                                </td>

                                {{-- QTY --}}
                                <td class="px-4 py-3 align-top">
                                    <span class="text-sm font-semibold 
                                        @if($inventory->type == 'IN') text-emerald-600
                                        @elseif($inventory->type == 'OUT') text-red-600
                                        @else text-amber-600 @endif">
                                        {{ $inventory->quantity }}
                                    </span>
                                </td>

                                {{-- STOCK BEFORE --}}
                                <td class="px-4 py-3 align-top text-gray-600">{{ $inventory->stock_before }} </td>

                                {{-- STOCK AFTER --}}
                                <td class="px-4 py-3 align-top font-medium text-gray-800">{{ $inventory->stock_after }} </td>

                                {{-- USER --}}
                                <td class="px-4 py-3 align-top">
                                    <div class="flex items-center gap-2">
                                        <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-emerald-100 to-emerald-50 text-xs font-bold text-emerald-700 shadow-sm">
                                            {{ strtoupper(substr($inventory->user->name ?? 'S', 0, 2)) }}
                                        </div>
                                        <span class="text-sm text-gray-700 break-words">{{ $inventory->user->name ?? '-' }}</span>
                                    </div>
                                </td>

                                {{-- TANGGAL --}}
                                <td class="px-4 py-3 align-top whitespace-nowrap">
                                    <div class="text-sm text-gray-700">{{ $inventory->created_at->format('d M Y') }}</div>
                                    <div class="text-xs text-gray-400">{{ $inventory->created_at->format('H:i') }}</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="rounded-full bg-emerald-50 p-3">
                                            <svg class="h-8 w-8 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                        <p class="mt-3 text-base font-medium text-gray-700">Belum ada data inventaris</p>
                                        <p class="mt-1 text-sm text-gray-400">Tambah pergerakan stok baru untuk memulai</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if($inventories->hasPages())
                <div class="border-t border-gray-100 bg-gray-50/30 px-4 py-3">
                    {{ $inventories->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
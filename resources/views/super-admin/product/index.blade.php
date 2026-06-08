@extends('layouts.app')

@section('content')
    <div class="p-4 md:p-6 space-y-6 max-w-full overflow-x-hidden bg-gradient-to-br from-emerald-50/30 to-white">

        {{-- HEADER SECTION --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <div class="h-7 w-1 rounded-full bg-emerald-500"></div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Manajemen Inventaris</p>
                </div>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-gray-900">Products</h1>
                <p class="mt-1 text-sm text-gray-500">Kelola stok, harga, dan informasi produk</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                {{-- EXPORT EXCEL --}}
                <a href="{{ route('super-admin.products.export-excel') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-600 bg-emerald-600 px-3.5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export Excel
                </a>

                {{-- EXPORT CSV --}}
                <a href="{{ route('super-admin.products.export') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-100">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export CSV
                </a>

                {{-- IMPORT BUTTON (MODAL TRIGGER) --}}
                <button type="button" onclick="document.getElementById('importModal').classList.remove('hidden')"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50 px-3.5 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-100">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    Import CSV
                </button>

                {{-- ADD PRODUCT --}}
                <a href="{{ route('super-admin.products.create') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3.5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Produk
                </a>
            </div>
        </div>

        {{-- SUCCESS ALERT --}}
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- FILTER AREA --}}
        <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
            <form method="GET" class="border-b border-gray-100 bg-gray-50/30 p-4 md:p-5">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 items-end">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-gray-500 uppercase tracking-wide">Cari
                            Produk</label>
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" />
                            </svg>
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Nama produk, SKU…"
                                class="w-full rounded-xl border border-gray-200 bg-white py-2 pl-10 pr-3 text-sm text-gray-900 placeholder-gray-400 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300 transition">
                        </div>
                    </div>
                    <div>
                        <label
                            class="mb-1.5 block text-xs font-semibold text-gray-500 uppercase tracking-wide">Kategori</label>
                        <select name="category"
                            class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300 transition">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label
                            class="mb-1.5 block text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</label>
                        <select name="status"
                            class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300 transition">
                            <option value="">Semua Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif
                            </option>
                        </select>
                    </div>
                    <div>
                        <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z" />
                            </svg>
                            Filter
                        </button>
                    </div>
                </div>
            </form>

            {{-- TABLE CARD --}}
            <div class="overflow-hidden">
                <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3.5 bg-white">
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-semibold text-gray-900">Daftar Produk</span>
                        <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                            {{ $products->total() }} item
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full table-auto text-sm">
                        <thead>
                            <tr
                                class="border-b border-gray-100 bg-gray-50/80 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                <th class="px-4 py-3 text-left">Produk</th>
                                <th class="px-4 py-3 text-left">SKU / Barcode</th>
                                <th class="px-4 py-3 text-left">Kategori</th>
                                <th class="px-4 py-3 text-left">Harga</th>
                                <th class="px-4 py-3 text-left">Stok</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($products as $product)
                                <tr class="hover:bg-emerald-50/30 transition-colors duration-150">
                                    <td class="px-4 py-3 align-top">
                                        <div class="flex items-center gap-3">
                                            @if ($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}"
                                                    class="h-9 w-9 rounded-lg border border-gray-200 object-cover">
                                            @else
                                                <div
                                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-gray-100">
                                                    <svg class="h-4 w-4 text-gray-400" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1.5"
                                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="text-sm font-medium text-gray-800">
                                                    {{ $product->product_name }}</div>
                                                @if ($product->brand)
                                                    <div class="text-xs text-gray-400">{{ $product->brand }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <div class="text-sm font-medium text-gray-800">{{ $product->sku }}</div>
                                        <div class="text-xs text-gray-400">{{ $product->barcode }}</div>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <span
                                            class="inline-flex items-center rounded-full border border-gray-200 bg-gray-50 px-2.5 py-0.5 text-xs font-semibold text-gray-700">
                                            {{ $product->category->category_name ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <div class="text-sm font-semibold text-gray-900">Rp
                                            {{ number_format($product->sell_price) }}</div>
                                        <div class="text-xs text-gray-400">Beli: Rp
                                            {{ number_format($product->buy_price) }}</div>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        @if ($product->stock <= $product->min_stock)
                                            <span
                                                class="inline-flex rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-600">
                                                {{ $product->stock }} (Rendah)
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                                                {{ $product->stock }} (Tersedia)
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        @if ($product->status == 'active')
                                            <span
                                                class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Aktif</span>
                                        @else
                                            <span
                                                class="inline-flex rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-500">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 align-top text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('super-admin.products.show', $product->id) }}"
                                                class="rounded-lg border border-gray-200 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-600 transition hover:bg-gray-50">
                                                Lihat
                                            </a>
                                            <a href="{{ route('super-admin.products.edit', $product->id) }}"
                                                class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1.5 text-xs font-medium text-amber-700 transition hover:bg-amber-100">
                                                Edit
                                            </a>
                                            <form action="{{ route('super-admin.products.destroy', $product->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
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
                                    <td colspan="7" class="px-4 py-16 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="rounded-full bg-emerald-50 p-3">
                                                <svg class="h-8 w-8 text-emerald-500" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                                </svg>
                                            </div>
                                            <p class="mt-3 text-base font-medium text-gray-700">Tidak ada produk ditemukan
                                            </p>
                                            <p class="mt-1 text-sm text-gray-400">Coba ubah filter pencarian atau tambah
                                                produk baru</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                @if ($products->hasPages())
                    <div class="border-t border-gray-100 bg-gray-50/30 px-4 py-3">
                        {{ $products->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- MODAL IMPORT (tetap seperti sebelumnya, hanya styling disesuaikan jika perlu) --}}
    @push('scripts')
        <script>
            // Fungsi untuk menutup modal jika diperlukan (opsional)
            function closeImportModal() {
                document.getElementById('importModal').classList.add('hidden');
            }
        </script>
    @endpush

    {{-- Pastikan modal import sudah ada di bagian bawah atau di tempat terpisah, jika belum maka bisa ditambahkan di sini --}}
    @if (!isset($skipImportModal))
        <div id="importModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <h3 class="text-lg font-semibold text-gray-900">Import CSV</h3>
                    <button type="button" onclick="closeImportModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <form action="{{ route('super-admin.products.import') }}" method="POST" enctype="multipart/form-data"
                    class="mt-4">
                    @csrf
                    <label class="mb-1.5 block text-xs font-semibold text-gray-500">Pilih file CSV</label>
                    <input type="file" name="file" accept=".csv" required
                        class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm">
                    <div class="mt-6 flex justify-end gap-2">
                        <button type="button" onclick="closeImportModal()"
                            class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50">Batal</button>
                        <button type="submit"
                            class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">Import</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

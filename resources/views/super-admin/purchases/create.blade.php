@extends('layouts.app')

@section('content')
<div class="p-4 md:p-6 max-w-7xl mx-auto space-y-6 bg-gradient-to-br from-emerald-50/30 to-white rounded-2xl">

    {{-- HEADER SECTION --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <div class="flex items-center gap-2">
                <div class="h-7 w-1 rounded-full bg-emerald-500"></div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Manajemen Pembelian</p>
            </div>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-gray-900">Buat Pembelian</h1>
            <p class="mt-1 text-sm text-gray-500">Buat transaksi pembelian dari supplier</p>
        </div>
        <div>
            @php $prefix = str_replace('_', '-', auth()->user()->role ?? 'super_admin'); @endphp
            <a href="{{ route($prefix . '.purchases.index') }}"
               class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-200 bg-white px-4 py-2 text-sm font-semibold text-emerald-700 shadow-sm transition hover:bg-emerald-50">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>
    </div>

    {{-- ERROR ALERT --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-600">
            <ul class="list-inside list-disc space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM --}}
    <form action="{{ route($prefix . '.purchases.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- LEFT CONTENT --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- INFORMASI PEMBELIAN --}}
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                        <h2 class="text-base font-semibold text-gray-900">Informasi Pembelian</h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            {{-- SUPPLIER --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Supplier</label>
                                <select name="supplier_id"
                                        class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300 transition">
                                    <option value="">Pilih Supplier</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->supplier_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            {{-- TANGGAL PEMBELIAN --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tanggal Pembelian</label>
                                <div class="relative">
                                    <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <input type="date" name="purchase_date" value="{{ date('Y-m-d') }}"
                                           class="w-full rounded-xl border border-gray-200 bg-white py-2 pl-10 pr-3 text-sm text-gray-900 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300 transition">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ITEM PEMBELIAN --}}
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                        <h2 class="text-base font-semibold text-gray-900">Item Pembelian</h2>
                        <button type="button" id="add-row"
                                class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3.5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Tambah Item
                        </button>
                    </div>
                    <div class="overflow-x-auto p-6 pt-0">
                        <table class="w-full min-w-[640px]" id="purchase-table">
                            <thead>
                                <tr class="border-b border-gray-100 bg-gray-50/50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    <th class="px-2 py-3">Produk</th>
                                    <th class="px-2 py-3">Qty</th>
                                    <th class="px-2 py-3">Harga</th>
                                    <th class="px-2 py-3">Subtotal</th>
                                    <th class="px-2 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="purchase-body">
                                {{-- FIRST ROW --}}
                                <tr>
                                    <td class="p-2">
                                        <select name="product_id[]"
                                                class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300">
                                            <option value="">Pilih Produk</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="p-2">
                                        <input type="number" name="quantity[]" class="qty w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300" value="1">
                                    </td>
                                    <td class="p-2">
                                        <input type="number" name="price[]" class="price w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300" value="0">
                                    </td>
                                    <td class="p-2">
                                        <input type="text" class="subtotal w-full rounded-lg bg-gray-50 border border-gray-200 px-3 py-2 text-sm text-gray-700" value="0" readonly>
                                    </td>
                                    <td class="p-2 text-center">
                                        <button type="button" class="remove-row inline-flex items-center justify-center rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- RIGHT SIDEBAR --}}
            <div class="space-y-6">
                {{-- RINGKASAN PEMBELIAN --}}
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden sticky top-6">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                        <h2 class="text-base font-semibold text-gray-900">Ringkasan Pembelian</h2>
                    </div>
                    <div class="p-6 space-y-5">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Total Seluruh</p>
                            <h2 id="grand-total" class="text-3xl font-bold text-emerald-700">Rp 0</h2>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Catatan</label>
                            <textarea name="note" rows="5" class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300 transition" placeholder="Catatan pembelian..."></textarea>
                        </div>
                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Pembelian
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    const addRowButton = document.getElementById('add-row');
    const purchaseBody = document.getElementById('purchase-body');

    // ADD ROW
    addRowButton.addEventListener('click', function () {
        const row = `
            <tr>
                <td class="p-2">
                    <select name="product_id[]" class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300">
                        <option value="">Pilih Produk</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                        @endforeach
                    </select>
                </td>
                <td class="p-2">
                    <input type="number" name="quantity[]" class="qty w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300" value="1">
                </td>
                <td class="p-2">
                    <input type="number" name="price[]" class="price w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300" value="0">
                </td>
                <td class="p-2">
                    <input type="text" class="subtotal w-full rounded-lg bg-gray-50 border border-gray-200 px-3 py-2 text-sm text-gray-700" value="0" readonly>
                </td>
                <td class="p-2 text-center">
                    <button type="button" class="remove-row inline-flex items-center justify-center rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-100">
                        Hapus
                    </button>
                </td>
            </tr>
        `;
        purchaseBody.insertAdjacentHTML('beforeend', row);
    });

    // REMOVE ROW
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-row')) {
            e.target.closest('tr').remove();
            calculateGrandTotal();
        }
    });

    // AUTO CALCULATE SUBTOTAL
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('qty') || e.target.classList.contains('price')) {
            const row = e.target.closest('tr');
            const qty = row.querySelector('.qty').value;
            const price = row.querySelector('.price').value;
            const subtotal = qty * price;
            row.querySelector('.subtotal').value = subtotal;
            calculateGrandTotal();
        }
    });

    // GRAND TOTAL
    function calculateGrandTotal() {
        let total = 0;
        document.querySelectorAll('.subtotal').forEach(function(item) {
            total += Number(item.value);
        });
        document.getElementById('grand-total').innerText = 'Rp ' + total.toLocaleString();
    }
    calculateGrandTotal();
</script>
@endsection
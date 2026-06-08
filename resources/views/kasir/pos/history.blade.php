@extends('layouts.app')

@section('content')
<div class="p-4 md:p-6 space-y-6 max-w-full overflow-x-hidden bg-gradient-to-br from-slate-50 to-white">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Riwayat Transaksi</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">Catatan Penjualan Kasir</h1>
            <p class="mt-1 text-sm text-slate-500">Lihat semua transaksi yang Anda lakukan, lengkap dengan invoice, total, pembayaran, dan detail struk.</p>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <a href="{{ route('kasir.pos.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100">
                <i class="ri-arrow-left-line text-base"></i>
                <span>Menu POS</span>
            </a>
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Transaksi</p>
            <h2 class="mt-4 text-3xl font-bold text-slate-900">{{ number_format($totalTransactions) }}</h2>
            <p class="mt-2 text-sm text-slate-500">Transaksi dalam periode yang difilter.</p>
        </div>
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Pendapatan</p>
            <h2 class="mt-4 text-3xl font-bold text-emerald-700">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
            <p class="mt-2 text-sm text-slate-500">Jumlah total dari transaksi yang dicatat.</p>
        </div>
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Rata-rata Transaksi</p>
            <h2 class="mt-4 text-3xl font-bold text-emerald-700">Rp {{ number_format($averageTicket, 0, ',', '.') }}</h2>
            <p class="mt-2 text-sm text-slate-500">Nilai rata-rata transaksi per penjualan.</p>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <form method="GET" class="border-b border-slate-200 bg-slate-50 p-5">
            <div class="grid gap-4 lg:grid-cols-4">
                <div>
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Cari Invoice</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="SALE-..."
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300">
                </div>
                <div>
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Dari Tanggal</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}"
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300">
                </div>
                <div>
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Sampai Tanggal</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}"
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                        <i class="ri-search-line"></i>
                        Filter
                    </button>
                    <a href="{{ route('kasir.pos.history') }}" class="inline-flex w-full items-center justify-center rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        <div class="overflow-x-auto p-5">
            <table class="min-w-full text-left text-sm text-slate-700">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <th class="px-4 py-3">Invoice</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Bayar</th>
                        <th class="px-4 py-3">Kembali</th>
                        <th class="px-4 py-3">Item</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($sales as $sale)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-4 font-medium text-slate-900">{{ $sale->invoice_number }}</td>
                        <td class="px-4 py-4 text-slate-600">{{ \Carbon\Carbon::parse($sale->sale_date)->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-4 font-semibold text-slate-900">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-4 text-slate-700">Rp {{ number_format($sale->payment_amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-4 text-slate-700">Rp {{ number_format($sale->change_amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-4 text-slate-700">{{ $sale->details->sum('quantity') }} produk</td>
                        <td class="px-4 py-4 text-center">
                            <a href="{{ route('kasir.pos.receipt', $sale) }}" class="inline-flex items-center gap-2 rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-200">
                                <i class="ri-eye-line"></i>
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-16 text-center text-slate-500">
                            Belum ada transaksi. Lakukan penjualan terlebih dahulu untuk melihat riwayat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sales->hasPages())
        <div class="border-t border-slate-200 bg-slate-50 px-4 py-4">
            {{ $sales->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

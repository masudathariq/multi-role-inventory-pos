@extends('layouts.app')

@section('content')
<div style="padding: 1.5rem 0;">

    {{-- HEADER --}}
    <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:1.5rem; flex-wrap:wrap; gap:12px;">

        <div>
            <h1 style="font-size:18px; font-weight:500; color:#111;">
                Product Detail
            </h1>

            <p style="font-size:13px; color:#6b7280; margin-top:3px;">
                Complete product information
            </p>
        </div>

        <div class="flex items-center gap-2">

            <a href="{{ route('super-admin.products.edit', $product->id) }}"
               class="inline-flex items-center gap-1.5 rounded-lg border border-amber-200 bg-amber-50 px-4 py-2 text-sm font-medium text-amber-700 transition hover:bg-amber-100">

                Edit

            </a>

            <a href="{{ route('super-admin.products.index') }}"
               class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50">

                Back

            </a>

        </div>

    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- LEFT CONTENT --}}
        <div class="space-y-6 xl:col-span-2">

            {{-- PRODUCT INFORMATION --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

                <div class="border-b border-gray-100 px-4 py-3.5">

                    <span class="text-sm font-medium text-gray-900">
                        Product information
                    </span>

                </div>

                <div class="p-5">

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        {{-- PRODUCT NAME --}}
                        <div>

                            <p class="mb-1 text-xs font-medium uppercase tracking-wide text-gray-400">
                                Product Name
                            </p>

                            <p class="text-sm font-medium text-gray-900">

                                {{ $product->product_name }}

                            </p>

                        </div>

                        {{-- STATUS --}}
                        <div>

                            <p class="mb-1 text-xs font-medium uppercase tracking-wide text-gray-400">
                                Status
                            </p>

                            @if($product->status == 'active')

                                <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-600">

                                    Active

                                </span>

                            @else

                                <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-500">

                                    Inactive

                                </span>

                            @endif

                        </div>

                        {{-- CATEGORY --}}
                        <div>

                            <p class="mb-1 text-xs font-medium uppercase tracking-wide text-gray-400">
                                Category
                            </p>

                            <span class="inline-flex rounded-full border border-gray-200 bg-gray-50 px-2.5 py-0.5 text-xs text-gray-600">

                                {{ $product->category->category_name ?? '-' }}

                            </span>

                        </div>

                        {{-- SUPPLIER --}}
                        <div>

                            <p class="mb-1 text-xs font-medium uppercase tracking-wide text-gray-400">
                                Supplier
                            </p>

                            <p class="text-sm text-gray-700">

                                {{ $product->supplier->supplier_name ?? '-' }}

                            </p>

                        </div>

                        {{-- SKU --}}
                        <div>

                            <p class="mb-1 text-xs font-medium uppercase tracking-wide text-gray-400">
                                SKU
                            </p>

                            <p class="text-sm font-medium text-gray-900">

                                {{ $product->sku }}

                            </p>

                        </div>

                        {{-- BARCODE --}}
                        <div>

                            <p class="mb-1 text-xs font-medium uppercase tracking-wide text-gray-400">
                                Barcode
                            </p>

                            <p class="text-sm text-gray-700">

                                {{ $product->barcode }}

                            </p>

                        </div>

                    </div>

                </div>

            </div>

            {{-- PRICE INFORMATION --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

                <div class="border-b border-gray-100 px-4 py-3.5">

                    <span class="text-sm font-medium text-gray-900">
                        Price information
                    </span>

                </div>

                <div class="p-5">

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                        {{-- BUY PRICE --}}
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">

                            <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                                Buy Price
                            </p>

                            <p class="mt-2 text-lg font-semibold text-gray-900">

                                Rp {{ number_format($product->buy_price) }}

                            </p>

                        </div>

                        {{-- SELL PRICE --}}
                        <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">

                            <p class="text-xs font-medium uppercase tracking-wide text-blue-400">
                                Sell Price
                            </p>

                            <p class="mt-2 text-lg font-semibold text-blue-700">

                                Rp {{ number_format($product->sell_price) }}

                            </p>

                        </div>

                        {{-- PROFIT --}}
                        <div class="rounded-xl border border-emerald-100 bg-emerald-50 p-4">

                            <p class="text-xs font-medium uppercase tracking-wide text-emerald-400">
                                Profit
                            </p>

                            <p class="mt-2 text-lg font-semibold text-emerald-700">

                                Rp {{ number_format($product->sell_price - $product->buy_price) }}

                            </p>

                        </div>

                    </div>

                </div>

            </div>

            {{-- DESCRIPTION --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

                <div class="border-b border-gray-100 px-4 py-3.5">

                    <span class="text-sm font-medium text-gray-900">
                        Description
                    </span>

                </div>

                <div class="p-5">

                    <p class="text-sm leading-relaxed text-gray-600">

                        {{ $product->description ?? 'No description available.' }}

                    </p>

                </div>

            </div>

        </div>

        {{-- RIGHT SIDEBAR --}}
        <div class="space-y-6">

            {{-- PRODUCT IMAGE --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

                <div class="border-b border-gray-100 px-4 py-3.5">

                    <span class="text-sm font-medium text-gray-900">
                        Product image
                    </span>

                </div>

                <div class="p-5">

                    @if($product->image)

                        <img src="{{ asset('storage/' . $product->image) }}"
                             class="h-80 w-full rounded-xl border border-gray-200 object-cover">

                    @else

                        <div class="flex h-80 items-center justify-center rounded-xl border border-gray-200 bg-gray-50">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-10 w-10 text-gray-300"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="1.5"
                                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>

                            </svg>

                        </div>

                    @endif

                </div>

            </div>

            {{-- STOCK INFORMATION --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

                <div class="border-b border-gray-100 px-4 py-3.5">

                    <span class="text-sm font-medium text-gray-900">
                        Stock information
                    </span>

                </div>

                <div class="space-y-5 p-5">

                    {{-- STOCK --}}
                    <div>

                        <p class="mb-2 text-xs font-medium uppercase tracking-wide text-gray-400">
                            Current Stock
                        </p>

                        @if($product->stock <= $product->min_stock)

                            <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-600">

                                {{ $product->stock }} Low

                            </span>

                        @else

                            <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">

                                {{ $product->stock }} Ready

                            </span>

                        @endif

                    </div>

                    {{-- MIN STOCK --}}
                    <div>

                        <p class="mb-2 text-xs font-medium uppercase tracking-wide text-gray-400">
                            Minimum Stock
                        </p>

                        <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-2 text-sm font-medium text-gray-700">

                            {{ $product->min_stock }}

                        </div>

                    </div>

                    {{-- UNIT --}}
                    <div>

                        <p class="mb-2 text-xs font-medium uppercase tracking-wide text-gray-400">
                            Unit
                        </p>

                        <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-2 text-sm font-medium text-gray-700">

                            {{ $product->unit }}

                        </div>

                    </div>

                </div>

            </div>

            {{-- QUICK ACTION --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

                <div class="border-b border-gray-100 px-4 py-3.5">

                    <span class="text-sm font-medium text-gray-900">
                        Quick action
                    </span>

                </div>

                <div class="space-y-3 p-5">

                    {{-- EDIT --}}
                    <a href="{{ route('super-admin.products.edit', $product->id) }}"
                       class="inline-flex w-full items-center justify-center rounded-lg border border-amber-200 bg-amber-50 py-2.5 text-sm font-medium text-amber-700 transition hover:bg-amber-100">

                        Edit Product

                    </a>

                    {{-- DELETE --}}
                    <form action="{{ route('super-admin.products.destroy', $product->id) }}"
                          method="POST"
                          onsubmit="return confirm('Delete this product?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="inline-flex w-full items-center justify-center rounded-lg border border-red-200 bg-red-50 py-2.5 text-sm font-medium text-red-600 transition hover:bg-red-100">

                            Delete Product

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
@endsection
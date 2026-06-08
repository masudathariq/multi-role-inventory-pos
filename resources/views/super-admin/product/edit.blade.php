@extends('layouts.app')

@section('content')

    <div class="p-6 max-w-7xl mx-auto">

        {{-- PAGE HEADER --}}
        <div class="mb-6 flex items-center justify-between">

            <div>

                <h1 class="text-3xl font-bold text-gray-800">
                    Edit Product
                </h1>

                <p class="text-gray-500 mt-1">
                    Update product information
                </p>

            </div>

            <a href="{{ route('super-admin.products.index') }}"
                class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100">

                Back

            </a>

        </div>

        {{-- VALIDATION ERROR --}}
        @if ($errors->any())
            <div class="mb-6 bg-red-100 border border-red-300 text-red-700 p-4 rounded-xl">

                <ul class="list-disc list-inside">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>
        @endif

        {{-- FORM --}}
        <form action="{{ route('super-admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- LEFT CONTENT --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- PRODUCT INFORMATION --}}
                    <div class="bg-white rounded-2xl shadow-sm border p-6">

                        <h2 class="text-xl font-semibold text-gray-800 mb-5">
                            Product Information
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            {{-- PRODUCT NAME --}}
                            <div class="md:col-span-2">

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Product Name
                                </label>

                                <input type="text" name="product_name"
                                    value="{{ old('product_name', $product->product_name) }}"
                                    class="w-full border-gray-300 rounded-xl shadow-sm">

                            </div>

                            {{-- BARCODE --}}
                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Barcode
                                </label>

                                <input type="text" name="barcode" value="{{ old('barcode', $product->barcode) }}"
                                    class="w-full border border-gray-300 rounded-xl shadow-sm px-3 py-2">

                            </div>

                            {{-- CATEGORY --}}
                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Category
                                </label>

                                <select name="category_id" class="w-full border-gray-300 rounded-xl shadow-sm">

                                    <option value="">
                                        Select Category
                                    </option>

                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $product->category_id == $category->id ? 'selected' : '' }}>

                                            {{ $category->category_name }}

                                        </option>
                                    @endforeach

                                </select>

                            </div>

                            {{-- SUPPLIER --}}
                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Supplier
                                </label>

                                <select name="supplier_id" class="w-full border-gray-300 rounded-xl shadow-sm">

                                    <option value="">
                                        Select Supplier
                                    </option>

                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}"
                                            {{ $product->supplier_id == $supplier->id ? 'selected' : '' }}>

                                            {{ $supplier->supplier_name }}

                                        </option>
                                    @endforeach

                                </select>

                            </div>

                        </div>

                    </div>

                    {{-- PRICE & STOCK --}}
                    <div class="bg-white rounded-2xl shadow-sm border p-6">

                        <h2 class="text-xl font-semibold text-gray-800 mb-5">
                            Price & Stock
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            {{-- BUY PRICE --}}
                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Buy Price
                                </label>

                                <input type="number" name="buy_price" value="{{ old('buy_price', $product->buy_price) }}"
                                    class="w-full border-gray-300 rounded-xl shadow-sm">

                            </div>

                            {{-- SELL PRICE --}}
                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Sell Price
                                </label>

                                <input type="number" name="sell_price"
                                    value="{{ old('sell_price', $product->sell_price) }}"
                                    class="w-full border-gray-300 rounded-xl shadow-sm">

                            </div>

                            {{-- STOCK --}}
                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Stock
                                </label>

                                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                                    class="w-full border-gray-300 rounded-xl shadow-sm">

                            </div>

                            {{-- MIN STOCK --}}
                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Minimum Stock
                                </label>

                                <input type="number" name="min_stock" value="{{ old('min_stock', $product->min_stock) }}"
                                    class="w-full border-gray-300 rounded-xl shadow-sm">

                            </div>

                            {{-- UNIT --}}
                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Unit
                                </label>

                                <input type="text" name="unit" value="{{ old('unit', $product->unit) }}"
                                    class="w-full border-gray-300 rounded-xl shadow-sm">

                            </div>

                            {{-- STATUS --}}
                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Status
                                </label>

                                <select name="status" class="w-full border-gray-300 rounded-xl shadow-sm">

                                    <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>

                                        Active

                                    </option>

                                    <option value="inactive" {{ $product->status == 'inactive' ? 'selected' : '' }}>

                                        Inactive

                                    </option>

                                </select>

                            </div>

                        </div>

                    </div>

                    {{-- DESCRIPTION --}}
                    <div class="bg-white rounded-2xl shadow-sm border p-6">

                        <h2 class="text-xl font-semibold text-gray-800 mb-5">
                            Description
                        </h2>

                        <textarea name="description" rows="5" class="w-full border-gray-300 rounded-xl shadow-sm">{{ old('description', $product->description) }}</textarea>

                    </div>

                </div>

                {{-- RIGHT SIDEBAR --}}
                <div class="space-y-6">

                    {{-- PRODUCT IMAGE --}}
                    <div class="bg-white rounded-2xl shadow-sm border p-6">

                        <h2 class="text-xl font-semibold text-gray-800 mb-5">
                            Product Image
                        </h2>

                        {{-- PREVIEW --}}
                        <div class="mb-4">

                            @if ($product->image)
                                <img id="preview-image" src="{{ asset('storage/' . $product->image) }}"
                                    class="w-full h-64 object-cover rounded-2xl border">
                            @else
                                <img id="preview-image" src="https://placehold.co/400x300?text=No+Image"
                                    class="w-full h-64 object-cover rounded-2xl border">
                            @endif

                        </div>

                        {{-- INPUT --}}
                        <input type="file" name="image" id="image-input"
                            class="w-full border-gray-300 rounded-xl shadow-sm">

                    </div>

                    {{-- PRODUCT INFO --}}
                    <div class="bg-white rounded-2xl shadow-sm border p-6">

                        <div class="space-y-4">

                            <div>

                                <p class="text-sm text-gray-500">
                                    SKU
                                </p>

                                <p class="font-semibold text-gray-800">
                                    {{ $product->sku }}
                                </p>

                            </div>

                            <div>

                                <p class="text-sm text-gray-500">
                                    Barcode
                                </p>

                                <p class="font-semibold text-gray-800">
                                    {{ $product->barcode }}
                                </p>

                            </div>

                        </div>

                    </div>

                    {{-- SUBMIT --}}
                    <div class="bg-white rounded-2xl shadow-sm border p-6">

                        <button type="submit"
                            class="inline-flex w-full items-center justify-center rounded-lg border border-indigo-700 bg-indigo-600 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">

                            Update Product

                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>

    {{-- IMAGE PREVIEW --}}
    <script>
        const imageInput = document.getElementById('image-input');

        const previewImage = document.getElementById('preview-image');

        imageInput.addEventListener('change', function(e) {

            const file = e.target.files[0];

            if (file) {
                previewImage.src = URL.createObjectURL(file);
            }

        });
    </script>

@endsection

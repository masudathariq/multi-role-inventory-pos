@extends('layouts.app')

@section('content')

<div class="p-6 max-w-4xl mx-auto">

    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-6">

        <div>

            <h1 class="text-3xl font-bold text-gray-800">
                Inventory Movement
            </h1>

            <p class="text-gray-500 mt-1">
                Manage stock movement
            </p>

        </div>

        @php $prefix = str_replace('_', '-', auth()->user()->role ?? 'super_admin'); @endphp
        <a href="{{ route($prefix . '.inventories.index') }}"
           class="px-5 py-3 bg-gray-200 rounded-xl">

            Back

        </a>

    </div>

    {{-- ERROR --}}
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
    <form action="{{ route($prefix . '.inventories.store') }}"
          method="POST">

        @csrf

        <div class="bg-white rounded-2xl border shadow-sm p-6 space-y-5">

            {{-- PRODUCT --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Product
                </label>

                <select name="product_id"
                        class="w-full border-gray-300 rounded-xl shadow-sm">

                    <option value="">
                        Select Product
                    </option>

                    @foreach($products as $product)

                        <option value="{{ $product->id }}">

                            {{ $product->product_name }}
                            (Stock : {{ $product->stock }})

                        </option>

                    @endforeach

                </select>

            </div>

            {{-- TYPE --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Movement Type
                </label>

                <select name="type"
                        class="w-full border-gray-300 rounded-xl shadow-sm">

                    <option value="IN">
                        Stock IN
                    </option>

                    <option value="OUT">
                        Stock OUT
                    </option>

                    <option value="ADJUSTMENT">
                        Adjustment
                    </option>

                </select>

            </div>

            {{-- QUANTITY --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Quantity
                </label>

                <input type="number"
                       name="quantity"
                       class="w-full border-gray-300 rounded-xl shadow-sm">

            </div>

            {{-- NOTE --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Note
                </label>

                <textarea name="note"
                          rows="5"
                          class="w-full border-gray-300 rounded-xl shadow-sm"
                          placeholder="Inventory note..."></textarea>

            </div>

            {{-- BUTTON --}}
            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl">

                Save Inventory Movement

            </button>

        </div>

    </form>

</div>

@endsection
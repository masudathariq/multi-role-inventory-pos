@extends('layouts.app')

@section('content')

<div class="p-6 max-w-3xl mx-auto">

    <div class="mb-6 flex items-center justify-between">

        <h1 class="text-3xl font-bold text-gray-800">
            Edit Supplier
        </h1>

        @php $prefix = str_replace('_', '-', auth()->user()->role ?? 'super_admin'); @endphp
        <a href="{{ route($prefix . '.suppliers.index') }}"
           class="px-5 py-3 bg-gray-200 rounded-xl">

            Back

        </a>

    </div>

    <form action="{{ route($prefix . '.suppliers.update', $supplier->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="bg-white rounded-2xl border shadow-sm p-6">

            {{-- SUPPLIER NAME --}}
            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Supplier Name
                </label>

                <input type="text"
                       name="supplier_name"
                       value="{{ $supplier->supplier_name }}"
                       class="w-full border-gray-300 rounded-xl shadow-sm">

            </div>

            {{-- PHONE --}}
            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Phone
                </label>

                <input type="text"
                       name="phone"
                       value="{{ $supplier->phone }}"
                       class="w-full border-gray-300 rounded-xl shadow-sm">

            </div>

            {{-- EMAIL --}}
            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Email
                </label>

                <input type="email"
                       name="email"
                       value="{{ $supplier->email }}"
                       class="w-full border-gray-300 rounded-xl shadow-sm">

            </div>

            {{-- ADDRESS --}}
            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Address
                </label>

                <textarea name="address"
                          rows="5"
                          class="w-full border-gray-300 rounded-xl shadow-sm">{{ $supplier->address }}</textarea>

            </div>

            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl">

                Update Supplier

            </button>

        </div>

    </form>

</div>

@endsection
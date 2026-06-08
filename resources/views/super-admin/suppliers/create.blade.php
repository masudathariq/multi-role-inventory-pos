@extends('layouts.app')

@section('content')

<div class="p-6 max-w-3xl mx-auto">

    <div class="mb-6">

        <h1 class="text-3xl font-bold text-gray-800">
            Add Supplier
        </h1>

    </div>

    @php $prefix = str_replace('_', '-', auth()->user()->role ?? 'super_admin'); @endphp
    <form action="{{ route($prefix . '.suppliers.store') }}"
          method="POST">

        @csrf

        <div class="bg-white rounded-2xl border shadow-sm p-6">

            {{-- SUPPLIER NAME --}}
            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Supplier Name
                </label>

                <input type="text"
                       name="supplier_name"
                       class="w-full border-gray-300 rounded-xl shadow-sm">

            </div>

            {{-- PHONE --}}
            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Phone
                </label>

                <input type="text"
                       name="phone"
                       class="w-full border-gray-300 rounded-xl shadow-sm">

            </div>

            {{-- EMAIL --}}
            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Email
                </label>

                <input type="email"
                       name="email"
                       class="w-full border-gray-300 rounded-xl shadow-sm">

            </div>

            {{-- ADDRESS --}}
            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Address
                </label>

                <textarea name="address"
                          rows="5"
                          class="w-full border-gray-300 rounded-xl shadow-sm"></textarea>

            </div>

            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl">

                Save Supplier

            </button>

        </div>

    </form>

</div>

@endsection
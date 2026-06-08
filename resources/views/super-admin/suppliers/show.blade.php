@extends('layouts.app')

@section('content')

<div class="p-6 max-w-4xl mx-auto">

    <div class="flex items-center justify-between mb-6">

        <h1 class="text-3xl font-bold text-gray-800">
            Supplier Detail
        </h1>

        @php $prefix = str_replace('_', '-', auth()->user()->role ?? 'super_admin'); @endphp
        <a href="{{ route($prefix . '.suppliers.index') }}"
           class="px-5 py-3 bg-gray-200 rounded-xl">

            Back

        </a>

    </div>

    <div class="bg-white rounded-2xl border shadow-sm p-6 space-y-6">

        <div>

            <p class="text-sm text-gray-500 mb-2">
                Supplier Name
            </p>

            <h2 class="text-2xl font-bold text-gray-800">

                {{ $supplier->supplier_name }}

            </h2>

        </div>

        <div>

            <p class="text-sm text-gray-500 mb-2">
                Phone
            </p>

            <p class="text-gray-700">

                {{ $supplier->phone ?? '-' }}

            </p>

        </div>

        <div>

            <p class="text-sm text-gray-500 mb-2">
                Email
            </p>

            <p class="text-gray-700">

                {{ $supplier->email ?? '-' }}

            </p>

        </div>

        <div>

            <p class="text-sm text-gray-500 mb-2">
                Address
            </p>

            <p class="text-gray-700 leading-relaxed">

                {{ $supplier->address ?? 'No address available.' }}

            </p>

        </div>

    </div>

</div>

@endsection
@extends('layouts.app')

@section('content')

<div class="p-6 max-w-7xl mx-auto">

    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-6">

        <div>

            <h1 class="text-3xl font-bold text-gray-800">
                Purchase Detail
            </h1>

            <p class="text-gray-500 mt-1">
                Purchase invoice information
            </p>

        </div>

        <div class="flex items-center gap-3">
            @php $prefix = str_replace('_', '-', auth()->user()->role ?? 'super_admin'); @endphp

            {{-- PRINT --}}
            <button onclick="window.print()"
                    class="px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl">

                Print Invoice

            </button>

            {{-- BACK --}}
                <a href="{{ route($prefix . '.purchases.index') }}"
                    class="px-5 py-3 bg-gray-200 rounded-xl">

                Back

            </a>

        </div>

    </div>

    {{-- PURCHASE INFO --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

        {{-- INVOICE --}}
        <div class="bg-white rounded-2xl border shadow-sm p-6">

            <p class="text-sm text-gray-500 mb-2">
                Invoice Number
            </p>

            <h2 class="text-2xl font-bold text-indigo-600">

                {{ $purchase->invoice_number }}

            </h2>

        </div>

        {{-- DATE --}}
        <div class="bg-white rounded-2xl border shadow-sm p-6">

            <p class="text-sm text-gray-500 mb-2">
                Purchase Date
            </p>

            <h2 class="text-2xl font-bold text-gray-800">

                {{ $purchase->purchase_date }}

            </h2>

        </div>

        {{-- TOTAL --}}
        <div class="bg-white rounded-2xl border shadow-sm p-6">

            <p class="text-sm text-gray-500 mb-2">
                Grand Total
            </p>

            <h2 class="text-2xl font-bold text-green-600">

                Rp {{ number_format($purchase->total_amount) }}

            </h2>

        </div>

    </div>

    {{-- SUPPLIER & USER --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

        {{-- SUPPLIER --}}
        <div class="bg-white rounded-2xl border shadow-sm p-6">

            <h2 class="text-xl font-semibold text-gray-800 mb-5">
                Supplier Information
            </h2>

            <div class="space-y-4">

                <div>

                    <p class="text-sm text-gray-500 mb-1">
                        Supplier Name
                    </p>

                    <p class="font-semibold text-gray-800">

                        {{ $purchase->supplier->supplier_name ?? '-' }}

                    </p>

                </div>

                <div>

                    <p class="text-sm text-gray-500 mb-1">
                        Phone
                    </p>

                    <p class="text-gray-700">

                        {{ $purchase->supplier->phone ?? '-' }}

                    </p>

                </div>

                <div>

                    <p class="text-sm text-gray-500 mb-1">
                        Email
                    </p>

                    <p class="text-gray-700">

                        {{ $purchase->supplier->email ?? '-' }}

                    </p>

                </div>

                <div>

                    <p class="text-sm text-gray-500 mb-1">
                        Address
                    </p>

                    <p class="text-gray-700 leading-relaxed">

                        {{ $purchase->supplier->address ?? '-' }}

                    </p>

                </div>

            </div>

        </div>

        {{-- PURCHASE INFO --}}
        <div class="bg-white rounded-2xl border shadow-sm p-6">

            <h2 class="text-xl font-semibold text-gray-800 mb-5">
                Purchase Information
            </h2>

            <div class="space-y-4">

                <div>

                    <p class="text-sm text-gray-500 mb-1">
                        Created By
                    </p>

                    <p class="font-semibold text-gray-800">

                        {{ $purchase->user->name ?? '-' }}

                    </p>

                </div>

                <div>

                    <p class="text-sm text-gray-500 mb-1">
                        Purchase Date
                    </p>

                    <p class="text-gray-700">

                        {{ $purchase->purchase_date }}

                    </p>

                </div>

                <div>

                    <p class="text-sm text-gray-500 mb-1">
                        Note
                    </p>

                    <p class="text-gray-700 leading-relaxed">

                        {{ $purchase->note ?? 'No note available.' }}

                    </p>

                </div>

            </div>

        </div>

    </div>

    {{-- PURCHASE ITEMS --}}
    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">

        <div class="p-6 border-b">

            <h2 class="text-xl font-semibold text-gray-800">
                Purchase Items
            </h2>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-100">

                    <tr>

                        <th class="px-4 py-4 text-left">
                            Product
                        </th>

                        <th class="px-4 py-4 text-left">
                            Quantity
                        </th>

                        <th class="px-4 py-4 text-left">
                            Price
                        </th>

                        <th class="px-4 py-4 text-left">
                            Subtotal
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($purchase->details as $detail)

                        <tr class="border-t hover:bg-gray-50">

                            {{-- PRODUCT --}}
                            <td class="px-4 py-4 font-semibold text-gray-800">

                                {{ $detail->product->product_name ?? '-' }}

                            </td>

                            {{-- QTY --}}
                            <td class="px-4 py-4">

                                {{ $detail->quantity }}

                            </td>

                            {{-- PRICE --}}
                            <td class="px-4 py-4">

                                Rp {{ number_format($detail->price) }}

                            </td>

                            {{-- SUBTOTAL --}}
                            <td class="px-4 py-4 font-semibold text-indigo-600">

                                Rp {{ number_format($detail->subtotal) }}

                            </td>

                        </tr>

                    @endforeach

                </tbody>

                {{-- FOOTER --}}
                <tfoot class="bg-gray-100">

                    <tr>

                        <td colspan="3"
                            class="px-4 py-4 text-right font-bold text-gray-800">

                            Grand Total

                        </td>

                        <td class="px-4 py-4 font-bold text-green-600 text-lg">

                            Rp {{ number_format($purchase->total_amount) }}

                        </td>

                    </tr>

                </tfoot>

            </table>

        </div>

    </div>

</div>

@endsection
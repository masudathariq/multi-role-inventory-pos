@extends('layouts.app')

@section('content')
<div style="padding: 1.5rem 0;">

    {{-- HEADER --}}
    <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:1.5rem; flex-wrap:wrap; gap:12px;">

        <div>
            <h1 style="font-size:18px; font-weight:500; color:#111;">
                Suppliers
            </h1>

            <p style="font-size:13px; color:#6b7280; margin-top:3px;">
                Manage supplier information
            </p>
        </div>

        @php $prefix = str_replace('_', '-', auth()->user()->role ?? 'super_admin'); @endphp
        <a href="{{ route($prefix . '.suppliers.create') }}"
           class="inline-flex items-center gap-1.5 rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-black transition">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-4 w-4"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="2">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M12 4v16m8-8H4"/>

            </svg>

            Add supplier

        </a>

    </div>

    {{-- SUCCESS ALERT --}}
    @if(session('success'))

        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">

            {{ session('success') }}

        </div>

    @endif

    {{-- FILTER --}}
    <div class="mb-4 rounded-xl border border-gray-200 bg-white p-4">

        <form method="GET">

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">

                <div class="sm:col-span-2 xl:col-span-3">

                    <label class="mb-1.5 block text-xs font-medium text-gray-500">
                        Search
                    </label>

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Supplier name, phone, email..."
                           class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-gray-400 focus:outline-none focus:ring-0">

                </div>

                <div class="flex items-end">

                    <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-4 w-4"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>

                        </svg>

                        Apply filter

                    </button>

                </div>

            </div>

        </form>

    </div>

    {{-- TABLE CARD --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

        {{-- TOP --}}
        <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3.5">

            <div class="flex items-center gap-2">

                <span class="text-sm font-medium text-gray-900">
                    Supplier list
                </span>

                <span class="rounded-full border border-gray-200 bg-gray-50 px-2.5 py-0.5 text-xs text-gray-500">

                    {{ $suppliers->total() }} items

                </span>

            </div>

        </div>

        {{-- TABLE --}}
        <div class="overflow-x-auto">

            <table class="min-w-full border-collapse">

                <thead>

                    <tr class="border-b border-gray-100 bg-white text-left">

                        <th class="px-4 py-3 text-xs font-medium uppercase tracking-wide text-gray-400">
                            No
                        </th>

                        <th class="px-4 py-3 text-xs font-medium uppercase tracking-wide text-gray-400">
                            Supplier
                        </th>

                        <th class="px-4 py-3 text-xs font-medium uppercase tracking-wide text-gray-400">
                            Phone
                        </th>

                        <th class="px-4 py-3 text-xs font-medium uppercase tracking-wide text-gray-400">
                            Email
                        </th>

                        <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wide text-gray-400">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($suppliers as $supplier)

                        <tr class="border-b border-gray-100 transition hover:bg-gray-50">

                            {{-- NO --}}
                            <td class="px-4 py-3 text-sm text-gray-500">

                                {{ $loop->iteration }}

                            </td>

                            {{-- SUPPLIER --}}
                            <td class="px-4 py-3">

                                <div class="flex items-center gap-3">

                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-gray-200 bg-gray-50">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="h-4 w-4 text-gray-300"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor">

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="1.5"
                                                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2m-2 0v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5m0 0H3"/>

                                        </svg>

                                    </div>

                                    <div>

                                        <div class="text-sm font-medium text-gray-900">

                                            {{ $supplier->supplier_name }}

                                        </div>

                                    </div>

                                </div>

                            </td>

                            {{-- PHONE --}}
                            <td class="px-4 py-3">

                                <div class="text-sm text-gray-700">

                                    {{ $supplier->phone ?? '-' }}

                                </div>

                            </td>

                            {{-- EMAIL --}}
                            <td class="px-4 py-3">

                                <div class="text-sm text-gray-700">

                                    {{ $supplier->email ?? '-' }}

                                </div>

                            </td>

                            {{-- ACTION --}}
                            <td class="px-4 py-3">

                                <div class="flex items-center justify-center gap-1.5">

                                    <a href="{{ route($prefix . '.suppliers.show', $supplier->id) }}"
                                       class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 transition hover:bg-gray-50">

                                        View

                                    </a>

                                    <a href="{{ route($prefix . '.suppliers.edit', $supplier->id) }}"
                                       class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-medium text-amber-700 transition hover:bg-amber-100">

                                        Edit

                                    </a>

                                    <form action="{{ route($prefix . '.suppliers.destroy', $supplier->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this supplier?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-100">

                                            Delete

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5"
                                class="px-4 py-16 text-center text-sm text-gray-400">

                                No suppliers found

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="border-t border-gray-100 px-4 py-3">

            {{ $suppliers->links() }}

        </div>

    </div>

</div>
@endsection
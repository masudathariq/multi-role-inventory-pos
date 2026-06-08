@extends('layouts.app')

@section('content')
<div class="p-4 md:p-6 space-y-6 max-w-full overflow-x-hidden bg-gradient-to-br from-emerald-50/30 to-white">

    {{-- HEADER SECTION --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <div class="flex items-center gap-2">
                <div class="h-7 w-1 rounded-full bg-emerald-500"></div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Manajemen Pengguna</p>
            </div>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-gray-900">Users</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola pengguna dan peran mereka dalam sistem</p>
        </div>
        <div>
            <a href="{{ route('super-admin.users.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Pengguna
            </a>
        </div>
    </div>

    {{-- FILTER AREA --}}
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
        <form method="GET" action="{{ route('super-admin.users.index') }}" class="border-b border-gray-100 bg-gray-50/30 p-4 md:p-5">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 items-end">
                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="mb-1.5 block text-xs font-semibold text-gray-500 uppercase tracking-wide">Cari Pengguna</label>
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" />
                        </svg>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, username, atau peran..."
                               class="w-full rounded-xl border border-gray-200 bg-white py-2 pl-10 pr-3 text-sm text-gray-900 placeholder-gray-400 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300 transition">
                    </div>
                </div>
                <div>
                    <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z" />
                        </svg>
                        Filter
                    </button>
                </div>
            </div>
        </form>

        {{-- TABLE CARD --}}
        <div class="overflow-hidden">
            <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3.5 bg-white">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-semibold text-gray-900">Daftar Pengguna</span>
                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                        {{ $users->total() }} item
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50/80 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            <th class="px-4 py-3">Pengguna</th>
                            <th class="px-4 py-3">Username</th>
                            <th class="px-4 py-3">Peran</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($users as $user)
                            <tr class="hover:bg-emerald-50/30 transition-colors duration-150">
                                {{-- USER --}}
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-emerald-100 to-emerald-50 text-xs font-bold text-emerald-700 shadow-sm">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                        </div>
                                        <div class="text-sm font-medium text-gray-800">{{ $user->name }}</div>
                                    </div>
                                </td>

                                {{-- USERNAME --}}
                                <td class="px-4 py-3 text-sm text-gray-600">
                                    {{ $user->username }}
                                </td>

                                {{-- ROLE --}}
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center rounded-full border border-gray-200 bg-gray-50 px-2.5 py-0.5 text-xs font-semibold text-gray-700">
                                        {{ Str::headline($user->role) }}
                                    </span>
                                </td>

                                {{-- ACTION --}}
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('super-admin.users.edit', $user) }}"
                                           class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-medium text-amber-700 transition hover:bg-amber-100">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('super-admin.users.destroy', $user) }}"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-100">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="rounded-full bg-emerald-50 p-3">
                                            <svg class="h-8 w-8 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                            </svg>
                                        </div>
                                        <p class="mt-3 text-base font-medium text-gray-700">Tidak ada pengguna</p>
                                        <p class="mt-1 text-sm text-gray-400">Belum ada data pengguna yang ditemukan</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if($users->hasPages())
                <div class="border-t border-gray-100 bg-gray-50/30 px-4 py-3">
                    {{ $users->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
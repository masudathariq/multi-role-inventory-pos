@extends('layouts.guest')

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold">Registrasi</h2>
        <p class="mt-1 text-sm text-slate-500">Buat akun dengan role yang tersedia.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <label for="name" class="text-sm font-semibold">Nama</label>
            <input id="name" name="name" value="{{ old('name') }}" required
                   class="mt-2 w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
            @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="username" class="text-sm font-semibold">Username</label>
            <input id="username" name="username" value="{{ old('username') }}" required
                   class="mt-2 w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
            @error('username') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="role" class="text-sm font-semibold">Role</label>
            <select id="role" name="role" required
                    class="mt-2 w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
                @foreach (['super_admin' => 'Super Admin', 'owner' => 'Owner', 'kasir' => 'Kasir', 'staff_gudang' => 'Staff Gudang'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('role') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('role') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="text-sm font-semibold">Password</label>
            <input id="password" name="password" type="password" required
                   class="mt-2 w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
            @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="text-sm font-semibold">Konfirmasi Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required
                   class="mt-2 w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
        </div>

        <button class="w-full rounded-lg bg-slate-950 px-4 py-3 text-sm font-bold text-white transition hover:bg-slate-800">
            Daftar
        </button>

        <p class="text-center text-sm text-slate-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-slate-950 hover:underline">Login</a>
        </p>
    </form>
@endsection

@csrf

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="text-sm font-semibold">Nama</label>
        <input id="name" name="name" value="{{ old('name', $user->name ?? '') }}" required
               class="mt-2 w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
        @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="username" class="text-sm font-semibold">Username</label>
        <input id="username" name="username" value="{{ old('username', $user->username ?? '') }}" required
               class="mt-2 w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
        @error('username') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="password" class="text-sm font-semibold">Password</label>
        <input id="password" name="password" type="password" {{ isset($user) ? '' : 'required' }}
               class="mt-2 w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
        @isset($user)
            <p class="mt-2 text-xs text-slate-500">Kosongkan jika tidak ingin mengganti password.</p>
        @endisset
        @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="password_confirmation" class="text-sm font-semibold">Konfirmasi Password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" {{ isset($user) ? '' : 'required' }}
               class="mt-2 w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
    </div>

    <div>
        <label for="role" class="text-sm font-semibold">Role</label>
        <select id="role" name="role" required
                class="mt-2 w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
            @foreach ($roles as $role)
                <option value="{{ $role }}" @selected(old('role', $user->role ?? '') === $role)>{{ Str::headline($role) }}</option>
            @endforeach
        </select>
        @error('role') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
    <a href="{{ route('super-admin.users.index') }}" class="inline-flex justify-center rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
        Batal
    </a>
    <button class="inline-flex justify-center rounded-lg bg-slate-950 px-4 py-2 text-sm font-bold text-white hover:bg-slate-800">
        Simpan
    </button>
</div>

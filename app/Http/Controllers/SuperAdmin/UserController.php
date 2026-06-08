<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Helpers\Activity;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class UserController extends Controller
{
    private const ROLES = ['super_admin', 'owner', 'kasir', 'staff_gudang'];

    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $users = User::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('role', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('super-admin.users.index', [
            'users' => $users,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('super-admin.users.create', [
            'roles' => self::ROLES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'alpha_dash', 'max:50', 'unique:users,username'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', Rule::in(self::ROLES)],
        ]);

        $user = User::create($validated);

        Activity::log(
            'User',
            'Create',
            "Created user {$user->name} with role {$user->role}."
        );

        return redirect()->route('super-admin.users.index')->with('status', 'User berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('super-admin.users.edit', [
            'roles' => self::ROLES,
            'user' => $user,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'alpha_dash', 'max:50', Rule::unique('users', 'username')->ignore($user)],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', Rule::in(self::ROLES)],
        ]);

        if (blank($validated['password'])) {
            unset($validated['password']);
        }

        $oldRole = $user->role;
        $oldName = $user->name;

        $user->update($validated);

        Activity::log(
            'User',
            'Update',
            "Updated user {$oldName} to {$user->name}. Role: {$oldRole} to {$user->role}."
        );

        return redirect()->route('super-admin.users.index')->with('status', 'User berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_if(auth()->id() === $user->id, 422, 'Tidak bisa menghapus akun sendiri.');

        $userName = $user->name;
        $role = $user->role;

        $user->delete();

        Activity::log(
            'User',
            'Delete',
            "Deleted user {$userName} with role {$role}."
        );

        return redirect()->route('super-admin.users.index')->with('status', 'User berhasil dihapus.');
    }
}

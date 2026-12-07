<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        $users = User::query()->with('permissions')->orderByDesc('is_superadmin')->orderBy('username')->get();
        $permissions = Permission::query()->orderBy('id')->get();

        return view('admin.users.index', compact('users', 'permissions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:100', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,id'],
        ]);

        $user = User::query()->create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'is_superadmin' => false,
        ]);

        $user->permissions()->sync($validated['permissions'] ?? []);

        return back()->with('success', "Akun admin {$user->username} berhasil dibuat.");
    }

    public function updatePermissions(Request $request, User $user): RedirectResponse
    {
        if ($user->is_superadmin) {
            return back()->with('error', 'Hak akses Superadmin otomatis mencakup seluruh modul.');
        }

        $validated = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,id'],
        ]);

        $user->permissions()->sync($validated['permissions'] ?? []);

        return back()->with('success', "Hak akses untuk {$user->username} berhasil diperbarui.");
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user->update(['password' => $validated['password']]);

        return back()->with('success', "Kata sandi {$user->username} berhasil direset.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if ($user->is_superadmin) {
            return back()->with('error', 'Akun Superadmin tidak dapat dihapus.');
        }

        $user->delete();

        return back()->with('success', 'Akun admin berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    private const ASSIGNABLE_ROLES = ['manager', 'admin', 'gudang'];

    public function index(Request $request): View
    {
        $users = User::query()
            ->with('roles')
            ->whereDoesntHave('roles', fn ($query) => $query->where('name', 'superAdmin'))
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = trim((string) $request->input('q'));
                $query->where(fn ($sub) => $sub
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%"));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        return view('users.form', ['user' => new User(), 'roles' => self::ASSIGNABLE_ROLES]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(self::ASSIGNABLE_ROLES)],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);

            $user->assignRole($validated['role']);

            return $user;
        });

        $user->sendEmailVerificationNotification();

        return redirect()->route('superadmin.users.index')->with('status', 'Akun pengguna berhasil dibuat. Tautan verifikasi telah dikirim ke email pengguna.');
    }

    public function edit(User $user): View
    {
        abort_if($user->hasRole('superAdmin'), 404);

        return view('users.form', [
            'user' => $user,
            'roles' => self::ASSIGNABLE_ROLES,
            'currentRole' => $user->getRoleNames()->first(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_if($user->hasRole('superAdmin'), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(self::ASSIGNABLE_ROLES)],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        DB::transaction(function () use ($validated, $user) {
            $changes = [
                'name' => $validated['name'],
                'email' => $validated['email'],
            ];

            if ($user->email !== $validated['email']) {
                $changes['email_verified_at'] = null;
            }

            if (! empty($validated['password'])) {
                $changes['password'] = $validated['password'];
            }

            $user->update($changes);
            $user->syncRoles([$validated['role']]);
        });

        return redirect()->route('superadmin.users.index')->with('status', 'Akun pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_if($user->hasRole('superAdmin') || $user->is(auth()->user()), 403);

        $user->delete();

        return redirect()->route('superadmin.users.index')->with('status', 'Akun pengguna berhasil dihapus.');
    }
}

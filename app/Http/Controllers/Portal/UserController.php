<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderByRaw("FIELD(role, 'super_admin', 'admin', 'member')")->orderBy('name')->get();
        return view('portal.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => ['required', Rule::in([User::ROLE_MEMBER, User::ROLE_ADMIN, User::ROLE_SUPER_ADMIN])],
            'jabatan' => 'required|string|max:120',
            'phone' => 'nullable|string|max:30',
        ]);

        $newUser = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'jabatan' => $validated['jabatan'],
            'phone' => $validated['phone'] ?? null,
            'is_active' => true,
        ]);

        AuditLog::record(
            Auth::id(),
            'CREATE_USER',
            'User',
            $newUser->id,
            "Ketua KADIN menambahkan akun pengelola baru: {$newUser->name} ({$newUser->roleLabel()}).",
            $request->ip()
        );

        return back()->with('success', "Akun {$newUser->name} ({$newUser->roleLabel()}) berhasil dibuat.");
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'role' => ['required', Rule::in([User::ROLE_MEMBER, User::ROLE_ADMIN, User::ROLE_SUPER_ADMIN])],
            'jabatan' => 'required|string|max:120',
            'phone' => 'nullable|string|max:30',
            'password' => 'nullable|string|min:6',
            'is_active' => 'nullable|boolean',
        ]);

        if ($user->id === Auth::id() && !$request->boolean('is_active')) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $data = [
            'name' => $validated['name'],
            'role' => $validated['role'],
            'jabatan' => $validated['jabatan'],
            'phone' => $validated['phone'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        AuditLog::record(
            Auth::id(),
            'UPDATE_USER',
            'User',
            $user->id,
            "Ketua KADIN memperbarui akun {$user->name} ({$user->roleLabel()}).",
            $request->ip()
        );

        return back()->with('success', "Akun {$user->name} berhasil diperbarui.");
    }
}

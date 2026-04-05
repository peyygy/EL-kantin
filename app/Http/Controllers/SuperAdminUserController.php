<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Canteen;
use Illuminate\Validation\Rule;

class SuperAdminUserController extends Controller
{
    /**
     * Display a listing of users
     */
    public function index()
    {
        $users = User::with('role', 'canteen')
            ->latest()
            ->paginate(20);
        
        return view('superadmin.users.index', ['users' => $users]);
    }

    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        $roles = Role::all();
        $canteens = Canteen::where('status', 'active')->orderBy('name')->get();

        return view('superadmin.users.create', [
            'roles' => $roles,
            'canteens' => $canteens,
        ]);
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
            'nisn' => 'nullable|string',
            'canteen_id' => 'nullable|integer|exists:canteens,id',
        ]);

        $role = Role::findOrFail((int) $validated['role_id']);

        if ($role->name === 'siswa') {
            $request->validate([
                'nisn' => 'required|regex:/^[0-9]{10}$/|unique:users,nisn',
                'canteen_id' => 'prohibited',
            ]);
        }

        if ($role->name === 'admin_kantin') {
            $request->validate([
                'canteen_id' => 'required|integer|exists:canteens,id',
                'nisn' => 'prohibited',
            ]);
        }

        if ($role->name === 'super_admin') {
            $request->validate([
                'canteen_id' => 'prohibited',
                'nisn' => 'prohibited',
            ]);
        }

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role_id' => $validated['role_id'],
            'nisn' => $role->name === 'siswa' ? $request->string('nisn')->toString() : null,
            'canteen_id' => $role->name === 'admin_kantin' ? (int) $request->input('canteen_id') : null,
            'status' => 'active',
        ]);

        return redirect()->route('superadmin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Display the specified user
     */
    public function show(User $user)
    {
        return view('superadmin.users.show', ['user' => $user]);
    }

    /**
     * Show the form for editing the specified user
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        $canteens = Canteen::where('status', 'active')->orderBy('name')->get();

        return view('superadmin.users.edit', [
            'user' => $user,
            'roles' => $roles,
            'canteens' => $canteens,
        ]);
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role_id' => 'required|exists:roles,id',
            'status' => 'required|in:active,inactive',
            'nisn' => 'nullable|string',
            'canteen_id' => 'nullable|integer|exists:canteens,id',
        ]);

        $role = Role::findOrFail((int) $validated['role_id']);

        if ($role->name === 'siswa') {
            $request->validate([
                'nisn' => [
                    'required',
                    'regex:/^[0-9]{10}$/',
                    Rule::unique('users', 'nisn')->ignore($user->id),
                ],
                'canteen_id' => 'prohibited',
            ]);
        }

        if ($role->name === 'admin_kantin') {
            $request->validate([
                'canteen_id' => 'required|integer|exists:canteens,id',
                'nisn' => 'prohibited',
            ]);
        }

        if ($role->name === 'super_admin') {
            $request->validate([
                'canteen_id' => 'prohibited',
                'nisn' => 'prohibited',
            ]);
        }

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
            'status' => $validated['status'],
            'nisn' => $role->name === 'siswa' ? $request->string('nisn')->toString() : null,
            'canteen_id' => $role->name === 'admin_kantin' ? (int) $request->input('canteen_id') : null,
        ];

        $user->update($payload);
        return redirect()->route('superadmin.users.index')->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Remove the specified user
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('superadmin.users.index')->with('success', 'User berhasil dihapus.');
    }
}

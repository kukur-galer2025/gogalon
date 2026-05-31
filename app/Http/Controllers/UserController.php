<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->orderBy('name');

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->paginate(15);

        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role'     => 'required|in:admin,pemilik,karyawan',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        logHistory('Users', 'tambah', "Tambah user baru: {$user->name} ({$user->role})", null, ['name' => $user->name, 'email' => $user->email, 'role' => $user->role]);

        return redirect()->route('users.index')->with('success', "User {$user->name} berhasil ditambahkan.");
    }

    public function update(Request $request, User $user)
    {
        $before = ['name' => $user->name, 'email' => $user->email, 'role' => $user->role];

        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|in:admin,pemilik,karyawan',
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:6|confirmed']);
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);

        logHistory('Users', 'edit', "Edit user: {$user->name}", $before, ['name' => $user->name, 'email' => $user->email, 'role' => $user->role]);

        return redirect()->route('users.index')->with('success', "User {$user->name} berhasil diupdate.");
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->with('error', 'Tidak dapat menghapus akun yang sedang digunakan.');
        }

        $before = ['name' => $user->name, 'email' => $user->email, 'role' => $user->role];
        $user->delete();

        logHistory('Users', 'hapus', "Hapus user: {$before['name']}", $before, null);

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}

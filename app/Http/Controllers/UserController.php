<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('refresh.token'); // Terapkan middleware jika diperlukan
    }

    public function index()
    {
        $users = User::all(); // Mengambil semua data pengguna
        return view('user', compact('users')); // Mengirim data ke view
    }

    public function create()
    {
        return view('createuser'); // Mengarahkan ke halaman pembuatan pengguna
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'FullName' => 'required|string|max:255',
            'Email' => 'required|string|email|max:255|unique:users',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|in:Admin,Customer', // Validasi role
        ]);

        User::create([
            'FullName' => $validatedData['FullName'],
            'Email' => $validatedData['Email'],
            'username' => $validatedData['username'],
            'password' => bcrypt($validatedData['password']),
            'role' => $request->role, // Tambahkan role
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        return view('edituser', compact('user')); // Mengarahkan ke halaman edit pengguna
    }

    public function update(Request $request, User $user)
    {
        $validatedData = $request->validate([
            'FullName' => 'required|string|max:255',
            'Email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->update([
            'FullName' => $validatedData['FullName'],
            'Email' => $validatedData['Email'],
            'username' => $validatedData['username'],
            'password' => $validatedData['password'] ? bcrypt($validatedData['password']) : $user->password,
        ]);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();
    
        // Cek jika request adalah AJAX
        if (request()->ajax()) {
            return response()->json(['success' => true], 200);
        }
    
        // Jika bukan AJAX, redirect ke halaman index dengan pesan sukses
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
    
}

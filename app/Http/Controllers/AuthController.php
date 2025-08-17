<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['login','register']]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('username', 'password');
        $user = User::where('username', $credentials['username'])->first();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Username tidak ditemukan.',
            ], 401);
        }

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Password yang dimasukkan salah.',
            ], 401);
        }

        $token = Auth::attempt($credentials);
        session(['username' => Auth::user()->username]);
        session()->flash('login_success', 'Anda telah berhasil login.');

        return response()->json([
            'status' => 'success',
            'user' => Auth::user(),
            'authorization' => [
                'token' => $token,
                'type' => 'bearer',
            ]
        ], 200);
    }



    public function register(Request $request)
    {
        $request->validate([
            'FullName' => 'required|string|max:255',
            'Email' => 'required|string|email|max:255',
            'username' => 'required|string|max:255',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'FullName' => $request->FullName,
            'Email' => $request->Email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

       
        return response()->json([
            'status' => 'success',
            'message' => 'User created successfully',
            'user' => $user
           
        ]);
    }

    public function profile()
    {
        try {
            $user = Auth::user();
            if (!$user) {
                \Log::error('User not authenticated in profile method');
                return response()->json([
                    'status' => 'error',
                    'message' => 'User not authenticated',
                ], 401);
            }
            \Log::info('Profile accessed by user: ' . $user->id);
            return response()->json([
                'status' => 'success',
                'user' => $user,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in profile method: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Error retrieving user information',
            ], 500);
        }
    }

    public function logout()
    {
        Auth::logout();
        return response()->json([
            'status' => 'success',
            'message' => 'Successfully logged out',
        ], 200);
    }
        public function refresh()
    {
        try {
            \Log::info('Mencoba me-refresh token untuk user: ' . Auth::id());
            $token = Auth::refresh();
            \Log::info('Token berhasil diperbarui: ' . $token);

            return response()->json([
                'status' => 'success',
                'user' => Auth::user(),
                'authorization' => [
                    'token' => $token,
                    'type' => 'bearer',
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Kesalahan saat me-refresh token: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Tidak dapat memuat ulang token',
            ], 401);
        }
    }
}
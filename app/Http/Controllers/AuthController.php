<?php
// app/Http/Controllers/AuthController.php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // ============ METHOD UNTUK WEB (Session Cookie) ============
    public function showLoginForm()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('user.dashboard');
        }
        
        return view('auth.login');
    }
    
    // Proses login untuk web (menggunakan session)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);
        
        $loginType = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        
        $credentials = [
            $loginType => $request->username,
            'password' => $request->password
        ];
        
        // Coba login dengan username atau email
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            User::where('id', $user->id)->update(['last_active_at' => now()]);
            
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            
            return redirect()->route('user.dashboard');
        }
        
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }

    /**
     * API Login untuk Mobile (menggunakan Sanctum token)
     */
    public function apiLogin(Request $request)
    {
        // TAMBAHKAN LOG INI UNTUK DEBUG
    \Log::info('API Login called', [
        'username' => $request->username,
        'headers' => $request->headers->all(),
        'ip' => $request->ip(),
        'method' => $request->method(),
        'path' => $request->path(),
        'full_url' => $request->fullUrl()
    ]);
    
        $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        $loginField = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        
        $credentials = [
            $loginField => $request->username,
            'password' => $request->password
        ];
        
        if (!Auth::attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'Username atau password salah'
            ], 401);
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Hapus token lama (opsional)
        $user->tokens()->delete();
        
        // Buat token baru
        $token = $user->createToken('mpus-mobile-app')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'username' => $user->username,
                'role' => $user->role,
                'nip' => $user->nip,
                'jabatan' => $user->jabatan,
            ]
        ]);
    }

    /**
     * Get data user yang sedang login (via token)
     * Endpoint: GET /api/user (dengan auth:sanctum)
     */
    public function getUser(Request $request)
    {
        $user = $request->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }
        
        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'nip' => $user->nip,
                'jabatan' => $user->jabatan,
            ]
        ]);
    }

    /**
     * API Logout for mobile (revoke token) Endpoint: POST /api/logout (dengan auth:sanctum)
     */
    public function apiLogout(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        
        if ($user) {
            $user->currentAccessToken()->delete();
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil'
        ]);
    }
}
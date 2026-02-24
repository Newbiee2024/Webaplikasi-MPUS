<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Cek apakah user adalah admin
    private function isAdmin()
    {
        return Auth::check() && Auth::user()->role === 'admin';
    }
    
    public function dashboard()
    {
        // Cek login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        // Cek role admin
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('user.dashboard')->with('error', 'Akses ditolak. Hanya admin yang dapat mengakses halaman ini.');
        }
        
        $totalUsers = User::count();
        $totalPbj = User::whereIn('role', ['admin', 'user'])->count();
        
        // PERBAIKAN: Kolom download_status sudah dihapus, jadi hapus variabel ini
        // atau ganti dengan logika lain jika diperlukan
        // $activeUsers = User::where('status', 'active')->count();
        
        // Alternatif: hitung user aktif berdasarkan last login atau lainnya
        $activeUsers = 0; // Atau gunakan logika lain
        
        return view('admin.dashboard', compact('totalUsers', 'totalPbj', 'activeUsers'));
    }
    
    public function indexPBJ()
    {
        // Cek login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        // Cek role admin
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('user.dashboard')->with('error', 'Akses ditolak. Hanya admin yang dapat mengakses halaman ini.');
        }
        
        $pbjs = User::whereIn('role', ['admin', 'user'])
                    ->orderBy('created_at', 'desc')
                    ->get();
        
        return view('admin.pbj.index', compact('pbjs'));
    }
    
    public function storePBJ(Request $request)
    {
        // Cek login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        // Cek role admin
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('user.dashboard')->with('error', 'Akses ditolak. Hanya admin yang dapat mengakses halaman ini.');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'nip' => 'required|string|unique:users',
            'email' => 'required|email|unique:users',
            'username' => 'required|string|unique:users',
            'password' => 'required|string|min:8',
            'jabatan' => 'required|string',
            'role' => 'required|in:admin,user',
        ]);
        
        User::create([
            'name' => $request->name,
            'nip' => $request->nip,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'jabatan' => $request->jabatan,
            'role' => $request->role,
            // PERBAIKAN: Hapus download_status karena kolom sudah tidak ada
        ]);
        
        return redirect()->route('admin.pbj.index')->with('success', 'PBJ berhasil ditambahkan!');
    }
    
    public function updatePBJ(Request $request, $id)
    {
        // Cek login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        // Cek role admin
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('user.dashboard')->with('error', 'Akses ditolak. Hanya admin yang dapat mengakses halaman ini.');
        }
        
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'nip' => 'required|string|unique:users,nip,' . $id,
            'email' => 'required|email|unique:users,email,' . $id,
            'username' => 'required|string|unique:users,username,' . $id,
            'jabatan' => 'required|string',
            'role' => 'required|in:admin,user',
        ]);
        
        $user->update([
            'name' => $request->name,
            'nip' => $request->nip,
            'email' => $request->email,
            'username' => $request->username,
            'jabatan' => $request->jabatan,
            'role' => $request->role,
        ]);
        
        return redirect()->route('admin.pbj.index')->with('success', 'PBJ berhasil diperbarui!');
    }
    
    public function destroyPBJ($id)
    {
        // Cek login
        if (!Auth::check()) {
            return response()->json(['error' => 'Silakan login terlebih dahulu.'], 401);
        }
        
        // Cek role admin
        if (Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'Akses ditolak. Hanya admin yang dapat mengakses halaman ini.'], 403);
        }
        
        $user = User::findOrFail($id);
        
        // Cegah penghapusan admin utama
        if ($user->id === 1) {
            return response()->json(['error' => 'Tidak dapat menghapus admin utama'], 403);
        }
        
        $user->delete();
        
        return response()->json(['success' => 'PBJ berhasil dihapus!']);
    }
    
    // PERBAIKAN: Method ini perlu dihapus atau diganti karena menggunakan download_status
    public function toggleDownloadStatus($id)
    {
        // Cek login
        if (!Auth::check()) {
            return response()->json(['error' => 'Silakan login terlebih dahulu.'], 401);
        }
        
        // Cek role admin
        if (Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'Akses ditolak. Hanya admin yang dapat mengakses halaman ini.'], 403);
        }
        
        // PERBAIKAN: Kolom download_status sudah dihapus
        // Hapus method ini atau ganti dengan logika lain
        
        // Alternatif 1: Hapus method ini sepenuhnya
        // return response()->json(['error' => 'Fitur ini tidak tersedia'], 400);
        
        // Alternatif 2: Ganti dengan toggle status lain jika ada
        // Contoh jika ada kolom 'is_active':
        /*
        $user = User::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();
        
        return response()->json([
            'success' => 'Status berhasil diubah!',
            'is_active' => $user->is_active
        ]);
        */
        
        // Untuk saat ini, kita nonaktifkan method ini
        return response()->json(['error' => 'Fitur ini tidak tersedia'], 400);
    }
}
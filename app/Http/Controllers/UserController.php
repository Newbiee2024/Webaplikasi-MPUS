<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PulsaRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function dashboard()
{
    $user = Auth::user();
    
    // Ambil data untuk ditampilkan di tabel (5 terbaru)
    $requests = PulsaRequest::where('user_id', $user->id)
        ->latest()
        ->take(5)
        ->get();
    
    // Ambil SEMUA data user untuk statistik
    $allUserRequests = PulsaRequest::where('user_id', $user->id)->get();
    
    $totalRequests = $allUserRequests->count();
    $approvedCount = $allUserRequests->where('status', 'disetujui')->count();
    $pendingCount = $allUserRequests->where('status', 'diajukan')->count();
    $rejectedCount = $allUserRequests->where('status', 'ditolak')->count();
    $draftCount = $allUserRequests->where('status', 'draft')->count();
    
    return view('user.dashboard', compact(
        'requests',
        'totalRequests',
        'approvedCount',
        'pendingCount',
        'rejectedCount',
        'draftCount'
    ));
}
    
    // ==================== ADMIN METHODS ====================
    
    /**
     * Display a listing of users (for admin)
     */
    public function index()
    {
        // Cek login dan role admin
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->with('error', 'Akses ditolak.');
        }
        
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }
    
    /**
     * Show the form for creating a new user (for admin)
     */
    public function create()
    {
        // Cek login dan role admin
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->with('error', 'Akses ditolak.');
        }
        
        return view('admin.users.create');
    }
    
    /**
     * Store a newly created user (for admin)
     */
    public function store(Request $request)
    {
        // Cek login dan role admin
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->with('error', 'Akses ditolak.');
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
        ]);
        
        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil ditambahkan!');
    }
    
    /**
     * Show the form for editing the specified user (for admin)
     */
    public function edit($id) // <- HANYA SATU DEKLARASI METHOD
    {
        // Cek login dan role admin
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->with('error', 'Akses ditolak.');
        }
        
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }
    
    /**
     * Update the specified user (for admin)
     */
    public function update(Request $request, $id)
    {
        // Cek login dan role admin
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->with('error', 'Akses ditolak.');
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
        
        $data = [
            'name' => $request->name,
            'nip' => $request->nip,
            'email' => $request->email,
            'username' => $request->username,
            'jabatan' => $request->jabatan,
            'role' => $request->role,
        ];
        
        // Update password jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        
        $user->update($data);
        
        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil diperbarui!');
    }
    
    /**
     * Remove the specified user (for admin)
     */
    public function destroy($id)
    {
        // Cek login dan role admin
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'Akses ditolak.'], 403);
        }
        
        $user = User::findOrFail($id);
        
        // Cegah penghapusan diri sendiri
        if ($user->id === Auth::id()) {
            return response()->json(['error' => 'Tidak dapat menghapus akun sendiri'], 403);
        }
        
        $user->delete();
        
        return response()->json(['success' => 'Pengguna berhasil dihapus!']);
    }
}
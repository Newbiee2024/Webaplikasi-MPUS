<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pbj;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PbjController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('user.dashboard')->with('error', 'Akses ditolak.');
        }
        
        $pbjs = Pbj::latest()->get();
        return view('admin.pbj.index', compact('pbjs'));
    }
    
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('user.dashboard')->with('error', 'Akses ditolak.');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'nip' => 'required|string|unique:pbjs,nip',
            'nomor_dipa' => 'nullable|string|max:255',
            'tanggal_dipa' => 'nullable|date',
        ]);
        
        Pbj::create([
            'name' => $request->name,
            'nip' => $request->nip,
            'nomor_dipa' => $request->nomor_dipa,
            'tanggal_dipa' => $request->tanggal_dipa,
        ]);
        
        return redirect()->route('admin.pbj.index')->with('success', 'PBJ berhasil ditambahkan!');
    }
    
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('user.dashboard')->with('error', 'Akses ditolak.');
        }
        
        $pbj = Pbj::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'nip' => 'required|string|unique:pbjs,nip,' . $id,
            'nomor_dipa' => 'nullable|string|max:255',
            'tanggal_dipa' => 'nullable|date',
        ]);
        
        $pbj->update([
            'name' => $request->name,
            'nip' => $request->nip,
            'nomor_dipa' => $request->nomor_dipa,
            'tanggal_dipa' => $request->tanggal_dipa,
        ]);
        
        return redirect()->route('admin.pbj.index')->with('success', 'PBJ berhasil diperbarui!');
    }
    
    public function destroy(Request $request, $id)
{
    if (!Auth::check()) {
        return $request->expectsJson()
            ? response()->json(['error' => 'Silakan login terlebih dahulu.'], 401)
            : redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
    }

    if (Auth::user()->role !== 'admin') {
        return $request->expectsJson()
            ? response()->json(['error' => 'Akses ditolak.'], 403)
            : redirect()->route('user.dashboard')->with('error', 'Akses ditolak.');
    }

    $pbj = Pbj::findOrFail($id);
    $pbj->delete();

    if ($request->expectsJson()) {
        return response()->json(['success' => 'PBJ berhasil dihapus!']);
    }

    return redirect()->route('admin.pbj.index')
        ->with('success', 'PBJ berhasil dihapus!');
}
}
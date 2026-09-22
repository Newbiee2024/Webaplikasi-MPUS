<?php

namespace App\Http\Controllers;

use App\Models\MasterAkun;
use Illuminate\Http\Request;

class MasterAkunController extends Controller
{
    // API Method untuk mobile
public function apiGetBySubKomponen($subKomponenId)
{
    $akuns = MasterAkun::all();
    return response()->json($akuns);
}
    public function index()
    {
        $akuns = MasterAkun::all(); // Hapus with('subKomponen')
        return view('master-anggaran.akun.index', compact('akuns'));
    }

    public function create()
    {
        // Hapus pengambilan data subKomponen
        return view('master-anggaran.akun.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_akun' => 'required|unique:master_akuns,kode_akun',
            'uraian_akun' => 'required'
        ]);

        MasterAkun::create([
            'kode_akun' => $request->kode_akun,
            'uraian_akun' => $request->uraian_akun,
            'is_downloaded' => false
        ]);

        return redirect()->route('admin.master-anggaran.akun.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $akun = MasterAkun::findOrFail($id);
        // Hapus pengambilan data subKomponen
        return view('master-anggaran.akun.edit', compact('akun'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_akun' => 'required|unique:master_akuns,kode_akun,' . $id,
            'uraian_akun' => 'required'
        ]);

        $akun = MasterAkun::findOrFail($id);
        $akun->update([
            'kode_akun' => $request->kode_akun,
            'uraian_akun' => $request->uraian_akun
        ]);

        return redirect()->route('admin.master-anggaran.akun.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $akun = MasterAkun::findOrFail($id);
        $akun->delete();

        return redirect()->route('admin.master-anggaran.akun.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}
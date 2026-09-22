<?php

namespace App\Http\Controllers;

use App\Models\MasterSubKomponen;
use Illuminate\Http\Request;

class MasterSubKomponenController extends Controller
{
    // API Method untuk mobile
public function apiGetByKomponen($komponenId)
{
    $subKomponens = MasterSubKomponen::all();
    return response()->json($subKomponens);
}
    public function index()
    {
        $subKomponens = MasterSubKomponen::all();
        return view('master-anggaran.sub-komponen.index', compact('subKomponens'));
    }

    public function create()
    {
        // Hapus pengambilan data komponen
        return view('master-anggaran.sub-komponen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_sub_komponen' => 'required|unique:master_sub_komponens',
            'uraian_sub_komponen' => 'required'
        ]);

        MasterSubKomponen::create([
            'kode_sub_komponen' => $request->kode_sub_komponen,
            'uraian_sub_komponen' => $request->uraian_sub_komponen
            // komponen_id tidak dikirim karena sudah dihapus
        ]);

        return redirect()->route('admin.master-anggaran.sub-komponen.index')
            ->with('success', 'Sub Komponen berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $subKomponen = MasterSubKomponen::findOrFail($id);
        return view('master-anggaran.sub-komponen.edit', compact('subKomponen'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_sub_komponen' => 'required|unique:master_sub_komponens,kode_sub_komponen,' . $id,
            'uraian_sub_komponen' => 'required'
        ]);

        $subKomponen = MasterSubKomponen::findOrFail($id);
        $subKomponen->update([
            'kode_sub_komponen' => $request->kode_sub_komponen,
            'uraian_sub_komponen' => $request->uraian_sub_komponen
        ]);

        return redirect()->route('admin.master-anggaran.sub-komponen.index')
            ->with('success', 'Sub Komponen berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $subKomponen = MasterSubKomponen::findOrFail($id);
        $subKomponen->delete();

        return redirect()->route('admin.master-anggaran.sub-komponen.index')
            ->with('success', 'Sub Komponen berhasil dihapus.');
    }
}
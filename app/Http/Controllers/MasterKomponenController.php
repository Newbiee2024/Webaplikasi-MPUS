<?php

namespace App\Http\Controllers;

use App\Models\MasterKomponen;
use Illuminate\Http\Request;

class MasterKomponenController extends Controller
{
    // API Method untuk mobile
public function apiGetBySubOutput($subOutputId)
{
    $komponens = MasterKomponen::all();
    return response()->json($komponens);
}
    public function index()
    {
        $komponens = MasterKomponen::all();
        return view('master-anggaran.komponen.index', compact('komponens'));
    }

    public function create()
    {
        // Hapus pengambilan data subOutputs
        return view('master-anggaran.komponen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_komponen' => 'required',
            'uraian_komponen' => 'required'
        ]);

        MasterKomponen::create($request->all());

        return redirect()->route('admin.master-anggaran.komponen.index')
            ->with('success', 'Komponen berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $komponen = MasterKomponen::findOrFail($id);
        return view('master-anggaran.komponen.edit', compact('komponen'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_komponen' => 'required',
            'uraian_komponen' => 'required'
        ]);

        $komponen = MasterKomponen::findOrFail($id);
        $komponen->update($request->all());

        return redirect()->route('admin.master-anggaran.komponen.index')
            ->with('success', 'Komponen berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $komponen = MasterKomponen::findOrFail($id);
        $komponen->delete();

        return redirect()->route('admin.master-anggaran.komponen.index')
            ->with('success', 'Komponen berhasil dihapus.');
    }
}
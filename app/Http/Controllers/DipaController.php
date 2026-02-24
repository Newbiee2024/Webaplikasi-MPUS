<?php

namespace App\Http\Controllers;

use App\Models\Dipa;
use Illuminate\Http\Request;

class DipaController extends Controller
{
    public function index()
    {
        $dipas = Dipa::orderBy('id', 'asc')->paginate(10);
        return view('admin.dipa.index', compact('dipas'));
    }

    public function create()
    {
        return view('admin.dipa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk' => 'required|string|max:255',
            'nama_rekanan' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'penanggung_jawab' => 'required|string|max:255'
        ]);

        Dipa::create($request->only([
            'produk',
            'nama_rekanan',
            'alamat',
            'penanggung_jawab'
        ]));

        return redirect()->route('admin.dipa.index')
            ->with('success', 'Data DIPA berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $dipa = Dipa::findOrFail($id);
        return view('admin.dipa.edit', compact('dipa'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'produk' => 'required|string|max:255',
            'nama_rekanan' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'penanggung_jawab' => 'required|string|max:255'
        ]);

        $dipa = Dipa::findOrFail($id);
        $dipa->update($request->only([
            'produk',
            'nama_rekanan',
            'alamat',
            'penanggung_jawab'
        ]));

        return redirect()->route('admin.dipa.index')
            ->with('success', 'Data DIPA berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $dipa = Dipa::findOrFail($id);
        $dipa->delete();

        return redirect()->route('admin.dipa.index')
            ->with('success', 'Data DIPA berhasil dihapus.');
    }
}
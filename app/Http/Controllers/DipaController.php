<?php
// app/Http/Controllers/DipaController.php

namespace App\Http\Controllers;

use App\Models\Dipa;
use Illuminate\Http\Request;

class DipaController extends Controller
{
    public function index(Request $request)
    {
        $query = Dipa::query();
        
        // Fitur pencarian
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('produk', 'like', "%{$search}%")
                  ->orWhere('nama_perusahaan', 'like', "%{$search}%")
                  ->orWhere('nama_rekanan', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%")
                  ->orWhere('penanggung_jawab', 'like', "%{$search}%")
                  ->orWhere('jabatan_penanggung_jawab', 'like', "%{$search}%");
            });
        }
        
        $dipas = $query->orderBy('id', 'desc')->paginate(10);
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
            'nama_perusahaan' => 'required|string|max:255',
            'nama_rekanan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'penanggung_jawab' => 'required|string|max:255',
            'jabatan_penanggung_jawab' => 'nullable|string|max:255'
        ]);

        Dipa::create($request->all());

        return redirect()->route('admin.dipa.index')
            ->with('success', 'Data rekanan berhasil ditambahkan.');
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
            'nama_perusahaan' => 'required|string|max:255',
            'nama_rekanan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'penanggung_jawab' => 'required|string|max:255',
            'jabatan_penanggung_jawab' => 'nullable|string|max:255'
        ]);

        $dipa = Dipa::findOrFail($id);
        $dipa->update($request->all());

        return redirect()->route('admin.dipa.index')
            ->with('success', 'Data rekanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $dipa = Dipa::findOrFail($id);
        $dipa->delete();

        return redirect()->route('admin.dipa.index')
            ->with('success', 'Data rekanan berhasil dihapus.');
    }
}
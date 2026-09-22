<?php

namespace App\Http\Controllers;

use App\Models\MasterOutput;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MasterOutputController extends Controller
{

// API Method untuk mobile
public function apiGetByKegiatan($kegiatanId)
{
    $outputs = MasterOutput::all();
    return response()->json($outputs);
}
    public function index()
    {
        // Hapus with(['kegiatan.program']) karena tidak perlu lagi
        $outputs = MasterOutput::all(); // atau ->orderBy('kode_output')->get()
        return view('master-anggaran.output.index', compact('outputs'));
    }

    public function create()
    {
        // Hapus $programs dan $kegiatans karena tidak digunakan
        return view('master-anggaran.output.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_output' => 'required|unique:master_outputs,kode_output',
            'uraian_output' => 'required'
        ]);

        MasterOutput::create($request->all());

        return redirect()->route('admin.master-anggaran.output.index')
            ->with('success', 'Output berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $output = MasterOutput::findOrFail($id);
        // Hapus $programs dan $kegiatans
        return view('master-anggaran.output.edit', compact('output'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_output' => [
                'required',
                Rule::unique('master_outputs')->ignore($id)
            ],
            'uraian_output' => 'required'
        ]);

        $output = MasterOutput::findOrFail($id);
        $output->update($request->all());

        return redirect()->route('admin.master-anggaran.output.index')
            ->with('success', 'Output berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $output = MasterOutput::findOrFail($id);
        $output->delete();

        return redirect()->route('admin.master-anggaran.output.index')
            ->with('success', 'Output berhasil dihapus.');
    }

    public function toggleDownload($id)
    {
        $output = MasterOutput::findOrFail($id);
        $output->is_downloaded = !$output->is_downloaded;
        $output->save();

        return redirect()->back()->with('success', 'Status download berhasil diperbarui.');
    }

}
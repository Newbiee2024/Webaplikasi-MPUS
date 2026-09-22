<?php

namespace App\Http\Controllers;

use App\Models\MasterSubOutput;
use Illuminate\Http\Request;

class MasterSubOutputController extends Controller
{
    // API Method untuk mobile
public function apiGetByOutput($outputId)
{
    $subOutputs = MasterSubOutput::all();
    return response()->json($subOutputs);
}
    public function index()
    {
        $subOutputs = MasterSubOutput::all();
        return view('master-anggaran.sub-output.index', compact('subOutputs'));
    }

    public function create()
    {
        // Tidak perlu mengambil data outputs lagi
        return view('master-anggaran.sub-output.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_sub_output' => 'required|string|max:255|unique:master_sub_outputs,kode_sub_output',
            'uraian_sub_output' => 'required|string|max:1000'
        ]);

        // Set output_id = 1 sebagai default atau null jika tidak required
        $data = $request->all();
        $data['output_id'] = 1; // atau bisa juga diisi null jika kolomnya nullable
        
        MasterSubOutput::create($data);

        return redirect()->route('admin.master-anggaran.sub-output.index')
            ->with('success', 'Sub Output berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $subOutput = MasterSubOutput::findOrFail($id);
        return view('master-anggaran.sub-output.edit', compact('subOutput'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_sub_output' => [
                'required',
                'string',
                'max:255',
                'unique:master_sub_outputs,kode_sub_output,' . $id
            ],
            'uraian_sub_output' => 'required|string|max:1000'
        ]);

        $subOutput = MasterSubOutput::findOrFail($id);
        $subOutput->update($request->all());

        return redirect()->route('admin.master-anggaran.sub-output.index')
            ->with('success', 'Sub Output berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $subOutput = MasterSubOutput::findOrFail($id);
        $subOutput->delete();

        return redirect()->route('admin.master-anggaran.sub-output.index')
            ->with('success', 'Sub Output berhasil dihapus.');
    }
}
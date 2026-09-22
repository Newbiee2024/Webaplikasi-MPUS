<?php

namespace App\Http\Controllers;

use App\Models\MasterProgram;
use Illuminate\Http\Request;

class MasterProgramController extends Controller
{
    // API Method untuk mobile
public function apiIndex()
{
    $programs = MasterProgram::all();
    return response()->json($programs);
}

    public function index()
    {
        $programs = MasterProgram::all();
        return view('master-anggaran.program.index', compact('programs'));
    }

    public function create()
    {
        return view('master-anggaran.program.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_program' => 'required|unique:master_programs',
            'uraian_program' => 'required'
        ]);

        MasterProgram::create($request->all());

        // ✅ PERBAIKI: Tambahkan 'admin.' di depan route
        return redirect()->route('admin.master-anggaran.program.index')
            ->with('success', 'Program berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $program = MasterProgram::findOrFail($id);
        return view('master-anggaran.program.edit', compact('program'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_program' => 'required|unique:master_programs,kode_program,' . $id,
            'uraian_program' => 'required'
        ]);

        $program = MasterProgram::findOrFail($id);
        $program->update($request->all());

        // ✅ PERBAIKI: Tambahkan 'admin.' di depan route
        return redirect()->route('admin.master-anggaran.program.index')
            ->with('success', 'Program berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $program = MasterProgram::findOrFail($id);
        $program->delete();

        // ✅ PERBAIKI: Tambahkan 'admin.' di depan route
        return redirect()->route('admin.master-anggaran.program.index')
            ->with('success', 'Program berhasil dihapus.');
    }

    // Opsional: Jika tidak digunakan, hapus method ini
    public function toggleDownload($id)
    {
        $program = MasterProgram::findOrFail($id);
        $program->is_downloaded = !$program->is_downloaded;
        $program->save();

        return redirect()->back()->with('success', 'Status download berhasil diperbarui.');
    }
}
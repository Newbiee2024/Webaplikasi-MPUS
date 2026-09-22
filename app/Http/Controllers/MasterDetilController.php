<?php

namespace App\Http\Controllers;

use App\Models\MasterDetil;
use App\Models\MasterAkun;
use App\Models\MasterSubKomponen;
use App\Models\MasterKomponen;
use App\Models\MasterSubOutput;
use App\Models\MasterOutput;
use App\Models\MasterKegiatan;
use App\Models\MasterProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MasterDetilController extends Controller
{
    // API Method untuk mobile
public function apiGetByAkun($akunId)
{
    $detils = MasterDetil::all();
    return response()->json($detils);
}
    public function index()
    {
        $detils = MasterDetil::with(['akun'])->get();
        return view('master-anggaran.detil.index', compact('detils'));
    }

    public function create()
    {
        $programs = MasterProgram::all();
        return view('master-anggaran.detil.create', compact('programs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'akun_id' => 'required|exists:master_akuns,id',
            'uraian_detil' => 'required|string'
        ]);

        try {
            MasterDetil::create([
                'akun_id' => $request->akun_id,
                'uraian_detil' => $request->uraian_detil
            ]);

            return redirect()->route('admin.master-anggaran.detil.index')
                ->with('success', 'Detil berhasil ditambahkan.');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menambahkan detil: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit(int $id)
{
    // Ambil data detil
    $detil = MasterDetil::findOrFail($id);
    
    // Ambil semua data master untuk dropdown
    $programs = MasterProgram::all();
    $kegiatans = MasterKegiatan::all();
    $outputs = MasterOutput::all();
    $subOutputs = MasterSubOutput::all();
    $komponens = MasterKomponen::all();
    $subKomponens = MasterSubKomponen::all();
    $akuns = MasterAkun::all();
    
    // Inisialisasi selected IDs dengan null
    $selectedProgramId = null;
    $selectedKegiatanId = null;
    $selectedOutputId = null;
    $selectedSubOutputId = null;
    $selectedKomponenId = null;
    $selectedSubKomponenId = null;
    $selectedAkunId = $detil->akun_id;
    
    // Ambil data akun
    $akun = MasterAkun::find($detil->akun_id);
    
    if ($akun) {
        $selectedSubKomponenId = $akun->sub_komponen_id;
        
        // Ambil sub komponen
        $subKomponen = MasterSubKomponen::find($akun->sub_komponen_id);
        
        if ($subKomponen) {
            $selectedKomponenId = $subKomponen->komponen_id;
            
            // Ambil komponen
            $komponen = MasterKomponen::find($subKomponen->komponen_id);
            
            if ($komponen) {
                $selectedSubOutputId = $komponen->sub_output_id;
                
                // Ambil sub output
                $subOutput = MasterSubOutput::find($komponen->sub_output_id);
                
                if ($subOutput) {
                    $selectedOutputId = $subOutput->output_id;
                    
                    // Ambil output
                    $output = MasterOutput::find($subOutput->output_id);
                    
                    if ($output) {
                        $selectedKegiatanId = $output->kegiatan_id;
                        
                        // Ambil kegiatan
                        $kegiatan = MasterKegiatan::find($output->kegiatan_id);
                        
                        if ($kegiatan) {
                            $selectedProgramId = $kegiatan->program_id;
                        }
                    }
                }
            }
        }
    }
    
    // Debug: log semua selected IDs
    Log::info('EDIT DETIL - ID: ' . $id);
    Log::info('selectedProgramId: ' . ($selectedProgramId ?? 'null'));
    Log::info('selectedKegiatanId: ' . ($selectedKegiatanId ?? 'null'));
    Log::info('selectedOutputId: ' . ($selectedOutputId ?? 'null'));
    Log::info('selectedSubOutputId: ' . ($selectedSubOutputId ?? 'null'));
    Log::info('selectedKomponenId: ' . ($selectedKomponenId ?? 'null'));
    Log::info('selectedSubKomponenId: ' . ($selectedSubKomponenId ?? 'null'));
    Log::info('selectedAkunId: ' . ($selectedAkunId ?? 'null'));
    
    return view('master-anggaran.detil.edit', compact(
        'detil',
        'programs',
        'kegiatans',
        'outputs',
        'subOutputs',
        'komponens',
        'subKomponens',
        'akuns',
        'selectedProgramId',
        'selectedKegiatanId',
        'selectedOutputId',
        'selectedSubOutputId',
        'selectedKomponenId',
        'selectedSubKomponenId',
        'selectedAkunId'
    ));
}

    public function update(Request $request, $id)
    {
        $request->validate([
            'akun_id' => 'required|exists:master_akuns,id',
            'uraian_detil' => 'required'
        ]);

        try {
            $detil = MasterDetil::findOrFail($id);
            $detil->update([
                'akun_id' => $request->akun_id,
                'uraian_detil' => $request->uraian_detil
            ]);

            return redirect()->route('admin.master-anggaran.detil.index')
                ->with('success', 'Detil berhasil diperbarui.');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui detil: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $detil = MasterDetil::findOrFail($id);
            $detil->delete();

            return redirect()->route('admin.master-anggaran.detil.index')
                ->with('success', 'Detil berhasil dihapus.');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus detil: ' . $e->getMessage());
        }
    }

    // Method untuk dropdown cascade
    public function getKegiatanByProgram($programId)
    {
        try {
            $kegiatans = MasterKegiatan::select('id', 'kode_kegiatan', 'uraian_kegiatan')->get();
            return response()->json($kegiatans);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getOutputByKegiatan($kegiatanId)
    {
        try {
            $outputs = MasterOutput::select('id', 'kode_output', 'uraian_output')->get();
            return response()->json($outputs);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getSubOutputByOutput($outputId)
    {
        try {
            $subOutputs = MasterSubOutput::select('id', 'kode_sub_output', 'uraian_sub_output')->get();
            return response()->json($subOutputs);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getKomponenBySubOutput($subOutputId)
    {
        try {
            $komponens = MasterKomponen::select('id', 'kode_komponen', 'uraian_komponen')->get();
            return response()->json($komponens);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getSubKomponenByKomponen($komponenId)
    {
        try {
            $subKomponens = MasterSubKomponen::select('id', 'kode_sub_komponen', 'uraian_sub_komponen')->get();
            return response()->json($subKomponens);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getAkunBySubKomponen($subKomponenId)
    {
        try {
            $akuns = MasterAkun::select('id', 'kode_akun', 'uraian_akun')->get();
            return response()->json($akuns);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
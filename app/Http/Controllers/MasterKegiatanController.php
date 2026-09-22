<?php

namespace App\Http\Controllers;

use App\Models\MasterKegiatan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class MasterKegiatanController extends Controller
{
    // API Method untuk mobile
public function apiGetByProgram($programId)
{
    // Karena tabel kegiatan sudah tidak punya relasi program_id, ambil semua
    $kegiatans = MasterKegiatan::all();
    return response()->json($kegiatans);
}
    public function index()
    {
        $kegiatans = MasterKegiatan::all();
        return view('master-anggaran.kegiatan.index', compact('kegiatans'));
    }

    public function create()
    {
        return view('master-anggaran.kegiatan.create');
    }

    public function store(Request $request)
    {
        // Debug: lihat data masuk
        Log::info('Data masuk:', $request->all());
        
        try {
            // Validasi
            $request->validate([
                'kode_kegiatan' => 'required|string|max:255|unique:master_kegiatans,kode_kegiatan',
                'uraian_kegiatan' => 'required|string'
            ]);

            // Siapkan data
            $data = [
                'kode_kegiatan' => $request->kode_kegiatan,
                'uraian_kegiatan' => $request->uraian_kegiatan,
                'is_downloaded' => false,
            ];

            // Cek apakah kolom program_id masih ada di tabel
            if (Schema::hasColumn('master_kegiatans', 'program_id')) {
                $data['program_id'] = null; // Set ke null jika kolomnya ada
                Log::info('Kolom program_id ditemukan, set ke null');
            }

            // Simpan data
            $kegiatan = MasterKegiatan::create($data);

            if ($kegiatan) {
                Log::info('Sukses simpan:', $kegiatan->toArray());
                return redirect()->route('admin.master-anggaran.kegiatan.index')
                    ->with('success', 'Kegiatan berhasil ditambahkan.');
            } else {
                return redirect()->back()
                    ->with('error', 'Gagal menambahkan kegiatan.')
                    ->withInput();
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validasi error:', $e->errors());
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
                
        } catch (\Exception $e) {
            Log::error('Error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit(int $id)
    {
        $kegiatan = MasterKegiatan::findOrFail($id);
        return view('master-anggaran.kegiatan.edit', compact('kegiatan'));
    }

    public function update(Request $request, $id)
    {
        $kegiatan = MasterKegiatan::findOrFail($id);
        
        try {
            $request->validate([
                'kode_kegiatan' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('master_kegiatans')->ignore($kegiatan->id)
                ],
                'uraian_kegiatan' => 'required|string'
            ]);

            $data = [
                'kode_kegiatan' => $request->kode_kegiatan,
                'uraian_kegiatan' => $request->uraian_kegiatan,
            ];

            $kegiatan->update($data);

            return redirect()->route('admin.master-anggaran.kegiatan.index')
                ->with('success', 'Kegiatan berhasil diperbarui.');
                
        } catch (\Exception $e) {
            Log::error('Error update: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $kegiatan = MasterKegiatan::findOrFail($id);
            $kegiatan->delete();

            return redirect()->route('admin.master-anggaran.kegiatan.index')
                ->with('success', 'Kegiatan berhasil dihapus.');
                
        } catch (\Exception $e) {
            Log::error('Error delete: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function toggleDownload($id)
    {
        try {
            $kegiatan = MasterKegiatan::findOrFail($id);
            $kegiatan->is_downloaded = !$kegiatan->is_downloaded;
            $kegiatan->save();

            return redirect()->back()
                ->with('success', 'Status download berhasil diperbarui.');
                
        } catch (\Exception $e) {
            Log::error('Error toggle download: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
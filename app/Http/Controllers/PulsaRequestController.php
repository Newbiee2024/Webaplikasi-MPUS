<?php

namespace App\Http\Controllers;

use App\Models\PulsaRequest;
use App\Models\MasterProgram;
use App\Models\MasterKegiatan;
use App\Models\MasterOutput;
use App\Models\MasterSubOutput;
use App\Models\MasterKomponen;
use App\Models\MasterSubKomponen;
use App\Models\MasterAkun;
use App\Models\MasterDetil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class PulsaRequestController extends Controller
{
    /**
 * User mengubah status menjadi diajukan (sebelumnya adalah approve)
 */
public function userApprove($id)
{
    $pulsaRequest = PulsaRequest::findOrFail($id);
    
    // Cek akses: hanya user pemilik yang bisa mengubah
    if ($pulsaRequest->user_id !== Auth::id()) {
        return redirect()->back()->with('error', 'Anda tidak memiliki akses ke pengajuan ini!');
    }
    
    // Update status menjadi 'diajukan' (bukan 'disetujui')
    DB::table('pulsa_requests')
        ->where('id', $id)
        ->update([
            'status' => 'diajukan',
            'updated_at' => now()
        ]);
    
    return redirect()->back()->with('success', 'Pengajuan berhasil diajukan!');
}
    
    
    // Menampilkan form edit
     public function edit($id)
    {
        $pulsaRequest = PulsaRequest::with([
            'program', 
            'kegiatan', 
            'output', 
            'subOutput', 
            'komponen', 
            'subKomponen', 
            'akun', 
            'detil'
        ])->findOrFail($id);
        
        // Cek akses: hanya user pemilik
        if ($pulsaRequest->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke pengajuan ini');
        }
        
        // Izinkan edit hanya untuk status DRAFT dan PENDING
        $allowedStatus = ['draft', 'diajukan', 'pending'];
        if (!in_array($pulsaRequest->status, $allowedStatus)) {
            return redirect()->route('pulsa-requests.show', $id)
                ->with('error', 'Pengajuan dengan status ' . ucfirst($pulsaRequest->status) . ' tidak dapat diedit');
        }
        
        $programs = MasterProgram::all();
        $kegiatans = MasterKegiatan::all();
        $outputs = MasterOutput::all();
        $subOutputs = MasterSubOutput::all();
        $komponens = MasterKomponen::all();
        $subKomponens = MasterSubKomponen::all();
        $akuns = MasterAkun::all();
        $detils = MasterDetil::all();
        
        return view('pulsa-requests.edit', compact(
            'pulsaRequest', 
            'programs',
            'kegiatans',
            'outputs',
            'subOutputs',
            'komponens',
            'subKomponens',
            'akuns',
            'detils'
        ));
    }


    // Data Pengajuan
    public function update(Request $request, $id)
    {
        $pulsaRequest = PulsaRequest::findOrFail($id);
        
        // Cek akses: hanya user pemilik
        if ($pulsaRequest->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke pengajuan ini');
        }
        
        // Izinkan update hanya untuk status DRAFT dan PENDING
        $allowedStatus = ['draft', 'diajukan', 'pending'];
        if (!in_array($pulsaRequest->status, $allowedStatus)) {
            return redirect()->route('pulsa-requests.show', $id)
                ->with('error', 'Pengajuan dengan status ' . ucfirst($pulsaRequest->status) . ' tidak dapat diupdate');
        }
        
        $validated = $request->validate([
            'judul_pengajuan' => 'required|string|max:255',
            'nomor_surat_permintaan' => 'required|string|max:100',
            'program_id' => 'required|exists:master_programs,id',
            'kegiatan_id' => 'required|exists:master_kegiatans,id',
            'output_id' => 'required|exists:master_outputs,id',
            'sub_output_id' => 'nullable|exists:master_sub_outputs,id',
            'komponen_id' => 'required|exists:master_komponens,id',
            'sub_komponen_id' => 'nullable|exists:master_sub_komponens,id',
            'akun_id' => 'required|exists:master_akuns,id',
            'detil_id' => 'nullable|exists:master_detils,id',
            'jumlah_nomor' => 'required|integer|min:1',
            'nilai_per_nomor' => 'required|numeric|min:1000',
            'dokumen_pendukung' => 'nullable|file|mimes:pdf,xls,xlsx,doc,docx,jpg,png|max:2048',
        ]);
        
        // Upload dokumen baru jika ada
        if ($request->hasFile('dokumen_pendukung')) {
            // Hapus file lama jika ada
            if ($pulsaRequest->dokumen_pendukung) {
                Storage::disk('public')->delete($pulsaRequest->dokumen_pendukung);
            }
            
            $path = $request->file('dokumen_pendukung')->store('dokumen-pendukung', 'public');
            $validated['dokumen_pendukung'] = $path;
        } else {
            // Pertahankan dokumen lama
            $validated['dokumen_pendukung'] = $pulsaRequest->dokumen_pendukung;
        }
        
        // Hitung total nilai
        $validated['total_nilai'] = $validated['jumlah_nomor'] * $validated['nilai_per_nomor'];
        
        // PERTAHANKAN STATUS, JANGAN UBAH KE DRAFT
        // Hapus baris yang mengubah status ke draft
        
        $pulsaRequest->update($validated);
        
        return redirect()->route('pulsa-requests.index')
            ->with('success', 'Pengajuan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pulsaRequest = PulsaRequest::findOrFail($id);
        
        // Cek akses: hanya user pemilik
        if ($pulsaRequest->user_id !== Auth::id()) {
            abort(403, 'Tidak dapat menghapus pengajuan ini');
        }
        
        // Izinkan hapus hanya untuk status DRAFT dan PENDING
        $allowedStatus = ['draft', 'diajukan', 'pending'];
        if (!in_array($pulsaRequest->status, $allowedStatus)) {
            return redirect()->route('pulsa-requests.index')
                ->with('error', 'Hanya pengajuan dengan status Draft atau Pending yang dapat dihapus!');
        }
        
        // Hapus file jika ada
        if ($pulsaRequest->dokumen_pendukung) {
            Storage::disk('public')->delete($pulsaRequest->dokumen_pendukung);
        }
        
        $pulsaRequest->delete();
        
        return redirect()->route('pulsa-requests.index')
            ->with('success', 'Pengajuan berhasil dihapus!');
    }

    // Tampilkan form input pengajuan
    public function create()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        $programs = MasterProgram::all();
        
        // Kirim collection kosong untuk dropdown lainnya
        $kegiatans = collect();
        $outputs = collect();
        $subOutputs = collect();
        $komponens = collect();
        $subKomponens = collect();
        $akuns = collect();
        $detils = collect();
        
        return view('pulsa-requests.create', compact(
            'programs',
            'kegiatans',
            'outputs',
            'subOutputs',
            'komponens',
            'subKomponens',
            'akuns',
            'detils'
        ));
    }

    // Simpan pengajuan baru
    public function store(Request $request)
{
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    
    try {
        // Data wajib tanpa validasi dulu
        $data = [
            'user_id' => Auth::id(),
            'judul_pengajuan' => $request->judul_pengajuan,
            'nomor_surat_permintaan' => $request->nomor_surat_permintaan,
            'program_id' => $request->program_id,
            'kegiatan_id' => $request->kegiatan_id,
            'output_id' => $request->output_id,
            'komponen_id' => $request->komponen_id,
            'akun_id' => $request->akun_id,
            'jumlah_nomor' => $request->jumlah_nomor,
            'nilai_per_nomor' => $request->nilai_per_nomor,
            'total_nilai' => $request->jumlah_nomor * $request->nilai_per_nomor,
            'status' => 'draft',
            'sub_output_id' => $request->sub_output_id,
            'sub_komponen_id' => $request->sub_komponen_id,
            'detil_id' => $request->detil_id,
        ];
        
        // Upload file
        if ($request->hasFile('dokumen_pendukung')) {
            $path = $request->file('dokumen_pendukung')->store('dokumen-pendukung', 'public');
            $data['dokumen_pendukung'] = $path;
        }
        
        PulsaRequest::create($data);
        
        return redirect()->route('user.dashboard')
            ->with('success', 'Pengajuan berhasil disimpan!');
            
    } catch (\Exception $e) {
        return redirect()->back()
            ->with('error', 'Error: ' . $e->getMessage())
            ->withInput();
    }
}

    public function index()
{
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    
    $user = Auth::user();
    
    // Ambil data untuk ditampilkan di tabel (pagination)
    if ($user->role === 'user' || $user->role === 'teknisi') {
        $requests = PulsaRequest::where('user_id', $user->id)
            ->latest()
            ->paginate(10);
            
        // Ambil SEMUA data user ini untuk statistik (tanpa pagination)
        $allUserRequests = PulsaRequest::where('user_id', $user->id)->get();
        
    } elseif ($user->role === 'admin') {
        $requests = PulsaRequest::whereIn('status', ['pending', 'approved', 'rejected'])
            ->latest()
            ->paginate(10);
            
        // Ambil SEMUA data untuk statistik admin
        $allUserRequests = PulsaRequest::whereIn('status', ['pending', 'approved', 'rejected'])->get();
        
    } else {
        $requests = PulsaRequest::latest()->paginate(10);
        $allUserRequests = PulsaRequest::all();
    }
    
    // Hitung statistik dari $allUserRequests (bukan dari $requests)
    $totalRequests = $allUserRequests->count();
    $draftCount = $allUserRequests->where('status', 'draft')->count();
    $pendingCount = $allUserRequests->where('status', 'diajukan')->count(); // atau 'pending' tergantung ENUM
    $approvedCount = $allUserRequests->where('status', 'disetujui')->count(); // atau 'approved'
    $rejectedCount = $allUserRequests->where('status', 'ditolak')->count(); // atau 'rejected'
    
    return view('pulsa-requests.index', compact(
        'requests', 
        'totalRequests',
        'draftCount',
        'pendingCount',
        'approvedCount',
        'rejectedCount'
    ));
}

    // Tampilkan detail pengajuan
    public function show($id)
{
    // Cari data pulsa request dengan relasi
    $pulsaRequest = PulsaRequest::with([
        'program', 
        'kegiatan', 
        'output', 
        'subOutput',
        'komponen', 
        'subKomponen', 
        'akun', 
        'detil',
        'user'
    ])->find($id); // Gunakan find() bukan findOrFail() dulu untuk debugging
    
    // Cek apakah data ditemukan
    if (!$pulsaRequest) {
        abort(404, 'Data pengajuan tidak ditemukan');
    }
    
    $user = Auth::user();
    
    // Cek akses
    if ($user->role !== 'admin' && $pulsaRequest->user_id !== $user->id) {
        abort(403, 'Anda tidak memiliki akses ke pengajuan ini');
    }
    
    // Kirim ke view
    return view('pulsa-requests.show', compact('pulsaRequest'));
}

    // AJAX untuk cascade dropdown
    public function getKegiatanByProgram($programId)
    {
        $kegiatans = MasterKegiatan::select('id', 'kode_kegiatan', 'uraian_kegiatan')->get();
        return response()->json($kegiatans);
    }

    public function getOutputByKegiatan($kegiatanId)
    {
        $outputs = MasterOutput::select('id', 'kode_output', 'uraian_output')->get();
        return response()->json($outputs);
    }

    public function getSubOutputByOutput($outputId)
    {
        $subOutputs = MasterSubOutput::select('id', 'kode_sub_output', 'uraian_sub_output')->get();
        return response()->json($subOutputs);
    }

    public function getKomponenBySubOutput($subOutputId)
    {
        $komponens = MasterKomponen::select('id', 'kode_komponen', 'uraian_komponen')->get();
        return response()->json($komponens);
    }

    public function getSubKomponenByKomponen($komponenId)
    {
        $subKomponens = MasterSubKomponen::select('id', 'kode_sub_komponen', 'uraian_sub_komponen')->get();
        return response()->json($subKomponens);
    }

    public function getAkunBySubKomponen($subKomponenId)
    {
        $akuns = MasterAkun::select('id', 'kode_akun', 'uraian_akun')->get();
        return response()->json($akuns);
    }

    public function getDetilByAkun($akunId)
    {
        $detils = MasterDetil::select('id', 'uraian_detil')->get();
        return response()->json($detils);
    }

    // ============= API METHODS FOR MOBILE =============

    /**
     * API: Get user's pulsa requests for mobile
     */
    public function apiIndex(Request $request)
    {
        $user = Auth::user();
        
        $pengajuan = PulsaRequest::where('user_id', $user->id)
            ->with(['program', 'kegiatan', 'output', 'subOutput', 'komponen', 'subKomponen', 'akun', 'detil'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($item) {
                return [
                    'id' => $item->id,
                    'judul' => $item->judul_pengajuan,
                    'nomor_surat' => $item->nomor_surat_permintaan,
                    'status' => $item->status,
                    'total' => $item->total_nilai,
                    'created_at' => $item->created_at,
                    'program' => $item->program ? $item->program->uraian_program : null,
                    'kegiatan' => $item->kegiatan ? $item->kegiatan->uraian_kegiatan : null,
                ];
            });
        
        return response()->json([
            'success' => true,
            'data' => $pengajuan
        ]);
    }

    /**
 * API: Get single pulsa request detail
 */
public function apiShow($id)
{
    $user = Auth::user();
    
    $pengajuan = PulsaRequest::with([
        'program', 'kegiatan', 'output', 'subOutput',
        'komponen', 'subKomponen', 'akun', 'detil', 'user'
    ])->find($id);
    
    if (!$pengajuan) {
        return response()->json([
            'success' => false,
            'message' => 'Data tidak ditemukan'
        ], 404);
    }
    
    // Pastikan user hanya bisa melihat miliknya sendiri (kecuali admin)
    if ($user->role !== 'admin' && $pengajuan->user_id !== $user->id) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ], 403);
    }
    
    return response()->json([
        'success' => true,
        'data' => $pengajuan
    ]);
}

    /**
     * API: Store new pulsa request
     */
    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string',
            'nomor_surat' => 'nullable|string',
            'program_id' => 'nullable|exists:master_programs,id',
            'kegiatan_id' => 'nullable|exists:master_kegiatans,id',
            'output_id' => 'nullable|exists:master_outputs,id',
            'sub_output_id' => 'nullable|exists:master_sub_outputs,id',
            'komponen_id' => 'nullable|exists:master_komponens,id',
            'sub_komponen_id' => 'nullable|exists:master_sub_komponens,id',
            'akun_id' => 'nullable|exists:master_akuns,id',
            'detil_id' => 'nullable|exists:master_detils,id',
            'jumlah_nomor' => 'required|integer|min:1',
            'nilai_per_nomor' => 'required|numeric|min:0',
        ]);
        
        $pengajuan = PulsaRequest::create([
            'user_id' => Auth::id(),
            'judul_pengajuan' => $request->judul,
            'nomor_surat_permintaan' => $request->nomor_surat,
            'program_id' => $request->program_id,
            'kegiatan_id' => $request->kegiatan_id,
            'output_id' => $request->output_id,
            'sub_output_id' => $request->sub_output_id,
            'komponen_id' => $request->komponen_id,
            'sub_komponen_id' => $request->sub_komponen_id,
            'akun_id' => $request->akun_id,
            'detil_id' => $request->detil_id,
            'jumlah_nomor' => $request->jumlah_nomor,
            'nilai_per_nomor' => $request->nilai_per_nomor,
            'total_nilai' => $request->jumlah_nomor * $request->nilai_per_nomor,
            'status' => 'draft',
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Pengajuan berhasil disimpan',
            'data' => $pengajuan
        ], 201);
    }

    /**
     * API: Update pulsa request (only draft)
     */
    public function apiUpdate(Request $request, $id)
    {
        $pengajuan = PulsaRequest::findOrFail($id);
        
        if ($pengajuan->user_id != Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }
        
        if ($pengajuan->status != 'draft') {
            return response()->json(['success' => false, 'message' => 'Tidak dapat diedit'], 400);
        }
        
        $pengajuan->update([
            'judul_pengajuan' => $request->judul ?? $pengajuan->judul_pengajuan,
            'nomor_surat_permintaan' => $request->nomor_surat ?? $pengajuan->nomor_surat_permintaan,
            'program_id' => $request->program_id ?? $pengajuan->program_id,
            'kegiatan_id' => $request->kegiatan_id ?? $pengajuan->kegiatan_id,
            'output_id' => $request->output_id ?? $pengajuan->output_id,
            'sub_output_id' => $request->sub_output_id ?? $pengajuan->sub_output_id,
            'komponen_id' => $request->komponen_id ?? $pengajuan->komponen_id,
            'sub_komponen_id' => $request->sub_komponen_id ?? $pengajuan->sub_komponen_id,
            'akun_id' => $request->akun_id ?? $pengajuan->akun_id,
            'detil_id' => $request->detil_id ?? $pengajuan->detil_id,
            'jumlah_nomor' => $request->jumlah_nomor ?? $pengajuan->jumlah_nomor,
            'nilai_per_nomor' => $request->nilai_per_nomor ?? $pengajuan->nilai_per_nomor,
            'total_nilai' => ($request->jumlah_nomor ?? $pengajuan->jumlah_nomor) * ($request->nilai_per_nomor ?? $pengajuan->nilai_per_nomor),
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Pengajuan berhasil diupdate'
        ]);
    }

    /**
     * API: Delete pulsa request (only draft)
     */
    public function apiDestroy($id)
    {
        $pengajuan = PulsaRequest::findOrFail($id);
        
        if ($pengajuan->user_id != Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }
        
        if ($pengajuan->status != 'draft') {
            return response()->json(['success' => false, 'message' => 'Tidak dapat dihapus'], 400);
        }
        
        $pengajuan->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Pengajuan berhasil dihapus'
        ]);
    }

    /**
     * API: Submit pengajuan (draft -> diajukan)
     */
    public function apiSubmit($id)
    {
        $pengajuan = PulsaRequest::findOrFail($id);
        
        if ($pengajuan->user_id != Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }
        
        if ($pengajuan->status != 'draft') {
            return response()->json(['success' => false, 'message' => 'Sudah diajukan'], 400);
        }
        
        $pengajuan->update(['status' => 'diajukan']);
        
        return response()->json([
            'success' => true,
            'message' => 'Pengajuan berhasil diajukan'
        ]);
    }

    /**
     * API: Get dashboard stats
     */
    public function apiDashboardStats()
    {
        $user = Auth::user();
        
        $stats = [
            'total' => PulsaRequest::where('user_id', $user->id)->count(),
            'diajukan' => PulsaRequest::where('user_id', $user->id)->where('status', 'diajukan')->count(),
            'disetujui' => PulsaRequest::where('user_id', $user->id)->where('status', 'disetujui')->count(),
            'ditolak' => PulsaRequest::where('user_id', $user->id)->where('status', 'ditolak')->count(),
            'draft' => PulsaRequest::where('user_id', $user->id)->where('status', 'draft')->count(),
        ];
        
        return response()->json($stats);
    }
    /**
 * API: Upload dokumen pendukung (template Excel)
 */
public function apiUploadDokumen(Request $request)
{
    try {
        $request->validate([
            'dokumen' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);
        
        $file = $request->file('dokumen');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('dokumen-pendukung', $fileName, 'public');
        
        return response()->json([
            'success' => true,
            'message' => 'File berhasil diupload',
            'path' => $filePath
        ], 200);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal upload file: ' . $e->getMessage()
        ], 500);
    }
}

}
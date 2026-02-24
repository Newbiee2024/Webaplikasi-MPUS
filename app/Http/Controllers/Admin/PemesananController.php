<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PulsaRequest;
use App\Models\Dipa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PemesananController extends Controller
{
    /**
     * Menampilkan daftar pemesanan (hanya yang status diajukan)
     */
    public function index()
    {
        $pemesanan = PulsaRequest::with(['user', 'program', 'kegiatan', 'akun'])
            ->where('status', 'diajukan')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Hitung statistik untuk semua status
        $pendingCount = PulsaRequest::where('status', 'diajukan')->count();
        $approvedCount = PulsaRequest::where('status', 'disetujui')->count();
        $rejectedCount = PulsaRequest::where('status', 'ditolak')->count();
        
        return view('admin.pemesanan.index', compact(
            'pemesanan', 
            'pendingCount', 
            'approvedCount', 
            'rejectedCount'
        ));
    }

    /**
     * Menampilkan detail pemesanan
     */
    public function show($id)
    {
        $pemesanan = PulsaRequest::with([
            'user', 
            'program', 
            'kegiatan', 
            'output', 
            'subOutput',
            'komponen', 
            'subKomponen', 
            'akun', 
            'detil'
        ])->findOrFail($id);
        
        // Ambil daftar rekanan untuk dropdown
        $rekanan = Dipa::orderBy('nama_rekanan')->get();
        
        return view('admin.pemesanan.show', compact('pemesanan', 'rekanan'));
    }

    /**
     * Menolak pemesanan dengan alasan
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string|min:10'
        ]);
        
        $pemesanan = PulsaRequest::findOrFail($id);
        
        DB::table('pulsa_requests')
            ->where('id', $id)
            ->update([
                'status' => 'ditolak',
                'alasan_penolakan' => $request->alasan_penolakan,
                'updated_at' => now()
            ]);
        
        return redirect()->route('admin.pemesanan.history')
            ->with('success', 'Pemesanan berhasil ditolak. Alasan telah dikirim ke pemesan.');
    }

    /**
     * Menyetujui pemesanan dengan memilih rekanan
     */
    public function approve(Request $request, $id)
    {
        $request->validate([
            'rekanan_id' => 'required|exists:dipas,id'
        ]);
        
        $pemesanan = PulsaRequest::findOrFail($id);
        $rekanan = Dipa::findOrFail($request->rekanan_id);
        
        DB::table('pulsa_requests')
            ->where('id', $id)
            ->update([
                'status' => 'disetujui',
                'rekanan_id' => $rekanan->id,
                'rekanan_nama' => $rekanan->nama_rekanan,
                'rekanan_alamat' => $rekanan->alamat,
                'rekanan_penanggung_jawab' => $rekanan->penanggung_jawab,
                'updated_at' => now()
            ]);
        
        return redirect()->route('admin.pemesanan.history')
            ->with('success', 'Pemesanan berhasil disetujui. Silakan download dokumen.');
    }

    /**
     * Menampilkan histori semua pemesanan
     */
    public function history(Request $request)
    {
        $query = PulsaRequest::with(['user', 'program', 'kegiatan', 'akun'])
            ->whereIn('status', ['disetujui', 'ditolak']);
        
        // Filter berdasarkan status
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }
        
        // Filter pencarian
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nomor_surat_permintaan', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }
        
        // Filter tanggal
        if ($request->has('date_from') && !empty($request->date_from)) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && !empty($request->date_to)) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $pemesanan = $query->orderBy('updated_at', 'desc')->paginate(10);
        
        return view('admin.pemesanan.history', compact('pemesanan'));
    }

    /**
     * Mengambil data history untuk AJAX
     */
    public function historyData()
    {
        $history = PulsaRequest::with('user')
            ->whereIn('status', ['disetujui', 'ditolak'])
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(function($item) {
                return [
                    'id' => $item->id,
                    'created_at' => $item->created_at->format('d/m/Y H:i'),
                    'updated_at' => $item->updated_at->format('d/m/Y H:i'),
                    'nomor_surat_permintaan' => $item->nomor_surat_permintaan,
                    'total_nilai' => $item->total_nilai,
                    'status' => $item->status,
                    'user' => $item->user ? ['name' => $item->user->name] : null
                ];
            });
        
        return response()->json($history);
    }

    /**
     * Download Surat Pesanan
     */
    public function downloadSurat($id)
    {
        $pemesanan = PulsaRequest::findOrFail($id);
        $pdf = app('dompdf.wrapper')->loadView('admin.pemesanan.surat-pesanan', compact('pemesanan'));
        return $pdf->download('Surat_Pesanan_' . $pemesanan->nomor_surat_permintaan . '.pdf');
    }

    /**
     * Download Lampiran
     */
    public function downloadLampiran($id)
    {
        $pemesanan = PulsaRequest::findOrFail($id);
        $pdf = app('dompdf.wrapper')->loadView('admin.pemesanan.lampiran', compact('pemesanan'));
        return $pdf->download('Lampiran_' . $pemesanan->nomor_surat_permintaan . '.pdf');
    }
}
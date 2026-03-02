<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PulsaRequest;
use App\Models\Pbj;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class DownloadSuratPdfBaruController extends Controller
{
    public function download($id)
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
            'detil',
            'rekanan'
        ])->findOrFail($id);

        // Validasi status harus disetujui
        if ($pemesanan->status !== 'disetujui') {
            return redirect()->back()->with('error', 'Surat pesanan hanya dapat didownload untuk pemesanan yang sudah disetujui!');
        }

        // Ambil data PBJ
        $pbj = Pbj::first();

        // Set locale Carbon ke Indonesia
        Carbon::setLocale('id');
        
        // Format tanggal
        $tanggalSukabumi = Carbon::parse($pemesanan->created_at)->translatedFormat('d F Y');
        $tanggalMulai = Carbon::parse($pemesanan->created_at)->translatedFormat('d F Y');
        $tanggalAkhir = Carbon::parse($pemesanan->created_at)->addDays(10)->translatedFormat('d F Y');

        // Data untuk dikirim ke view
        $data = [
            'pemesanan' => $pemesanan,
            'pbj' => $pbj,
            'tanggalSukabumi' => $tanggalSukabumi,
            'tanggalMulai' => $tanggalMulai,
            'tanggalAkhir' => $tanggalAkhir,
            'nilaiPerNomor' => (float)($pemesanan->nilai_per_nomor ?? 0),
            'totalNilai' => (float)($pemesanan->total_nilai ?? 0),
            'jumlahNomor' => (int)($pemesanan->jumlah_nomor ?? 0),
        ];

        // Load view - gunakan view yang sudah ada dan hapus logo dari view
        $pdf = Pdf::loadView('admin.pemesanan.surat-pesanan-pdf-baru', $data);
        
        // Set paper size dan orientation
        $pdf->setPaper('A4', 'portrait');
        
        // Set option minimal
        $pdf->setOptions([
            'defaultFont' => 'Times New Roman',
            'isRemoteEnabled' => false,
            'isHtml5ParserEnabled' => true
        ]);
        
        // Bersihkan nomor surat dari karakter yang tidak diizinkan
        $nomorSuratBersih = preg_replace('/[\/\\\\]/', '-', $pemesanan->nomor_surat_permintaan);
        
        // Nama file
        $filename = 'Surat_Pesanan_' . $nomorSuratBersih . '.pdf';

        // Download PDF
        return $pdf->download($filename);
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PulsaRequest;

class DownloadLampiranController extends Controller
{
    public function download($id)
    {
        $pemesanan = PulsaRequest::findOrFail($id);
        
        // Validasi apakah ada file lampiran
        if (!$pemesanan->dokumen_pendukung) {
            return redirect()->back()->with('error', 'Tidak ada file lampiran untuk pemesanan ini!');
        }

        // Path file di storage
        $filePath = storage_path('app/public/' . $pemesanan->dokumen_pendukung);
        
        // Cek apakah file ada
        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File lampiran tidak ditemukan di server!');
        }

        // Dapatkan ekstensi file asli
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        
        // Buat nama file dari nomor surat dan judul pengajuan
        $nomorSurat = $pemesanan->nomor_surat_permintaan;
        $judul = $pemesanan->judul_pengajuan;
        
        // Bersihkan dari karakter yang tidak diizinkan
        $nomorSuratBersih = $this->sanitizeFilename($nomorSurat);
        $judulBersih = $this->sanitizeFilename($judul);
        
        // Potong judul jika terlalu panjang (maks 50 karakter)
        if (strlen($judulBersih) > 50) {
            $judulBersih = substr($judulBersih, 0, 50) . '...';
        }
        
        // Format: Nomor Surat - Judul Pengajuan.ekstensi
        $filename = $nomorSuratBersih . ' - ' . $judulBersih . '.' . $extension;
        
        // Download file dengan nama baru
        return response()->download($filePath, $filename, [
            'Content-Type' => mime_content_type($filePath)
        ]);
    }
    
    /**
     * Membersihkan string dari karakter yang tidak diizinkan dalam nama file
     */
    private function sanitizeFilename($string)
    {
        // Karakter yang tidak diizinkan dalam nama file Windows/Linux
        $string = preg_replace('/[\/\\\\:*?"<>|]/', '-', $string);
        
        // Hapus spasi berlebih
        $string = preg_replace('/\s+/', ' ', $string);
        
        // Trim spasi di awal dan akhir
        $string = trim($string);
        
        return $string;
    }
}
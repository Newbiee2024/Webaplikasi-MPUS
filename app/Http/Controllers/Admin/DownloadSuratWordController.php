<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PulsaRequest;
use App\Models\Pbj;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\SimpleType\Jc;
use Carbon\Carbon;

class DownloadSuratWordController extends Controller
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

        // Buat objek PhpWord
        $phpWord = new PhpWord();
        
        // Set default font
        $phpWord->setDefaultFontName('Times New Roman');
        $phpWord->setDefaultFontSize(12);

        // Tambah section dengan margin
        $section = $phpWord->addSection([
            'marginLeft' => 1440,  // 1 inch = 1440 twips
            'marginRight' => 1440,
            'marginTop' => 1440,
            'marginBottom' => 1440
        ]);

        // LOGO dan HEADER
        $table = $section->addTable([
            'borderSize' => 0,
            'cellMargin' => 80,
            'alignment' => Jc::CENTER
        ]);
        
        $table->addRow();
        
        // Cell untuk logo
        $cellLogo = $table->addCell(2000, ['valign' => 'center']);
        
        // Cek file logo
        $logoPath = public_path('images/logo-bps.png');
        if (file_exists($logoPath)) {
            $cellLogo->addImage($logoPath, [
                'width' => 80,
                'height' => 80,
                'alignment' => Jc::CENTER
            ]);
        }
        
        // Cell untuk judul
        $cellTitle = $table->addCell(9000, ['valign' => 'center']);
        $cellTitle->addText('BADAN PUSAT STATISTIK', ['bold' => true, 'size' => 14], ['alignment' => Jc::CENTER]);
        $cellTitle->addText('KOTA SUKABUMI', ['bold' => true, 'size' => 14], ['alignment' => Jc::CENTER]);
        $cellTitle->addText('Jl. Selabintana No. 14 Kota Sukabumi', ['italic' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $cellTitle->addText('________________________', [], ['alignment' => Jc::CENTER]);

        $section->addTextBreak(1);

        // JUDUL SURAT
        $section->addText('SURAT PESANAN', ['bold' => true, 'size' => 14], ['alignment' => Jc::CENTER]);
        $section->addText('(PURCHASE ORDER)', ['size' => 12], ['alignment' => Jc::CENTER]);
        $section->addTextBreak(0.5);
        $section->addText('Nomor : ' . $pemesanan->nomor_surat_permintaan, ['bold' => true], ['alignment' => Jc::CENTER]);
        $section->addTextBreak(1);

        // Paket Pekerjaan
        $section->addText('Paket Pekerjaan : ' . $pemesanan->judul_pengajuan, ['bold' => true]);
        $section->addTextBreak(1);

        // PEMESAN
        $section->addText('Yang bertanda tangan di bawah ini:', []);
        $section->addTextBreak(0.5);

        $pemesanTable = $section->addTable(['borderSize' => 0, 'cellMargin' => 50]);
        
        // Nama Pemesan (dari PBJ)
        $pemesanTable->addRow();
        $pemesanTable->addCell(2000)->addText('Nama', ['bold' => true]);
        $pemesanTable->addCell(200)->addText(':');
        $pemesanTable->addCell(6000)->addText($pbj->name ?? $pemesanan->user->name ?? '-');
        
        // Jabatan
        $pemesanTable->addRow();
        $pemesanTable->addCell(2000)->addText('Jabatan', ['bold' => true]);
        $pemesanTable->addCell(200)->addText(':');
        $pemesanTable->addCell(6000)->addText('Pejabat Pengadaan BPS Kota Sukabumi');
        
        // Alamat
        $pemesanTable->addRow();
        $pemesanTable->addCell(2000)->addText('Alamat', ['bold' => true]);
        $pemesanTable->addCell(200)->addText(':');
        $pemesanTable->addCell(6000)->addText('Jl. Selabintana no 14 Kota Sukabumi');

        $section->addTextBreak(0.5);
        $section->addText('dalam hal ini mewakili Pengguna Barang/Jasa pada Badan Pusat Statistik Kota Sukabumi selanjutnya disebut sebagai Pemesan;', ['italic' => true]);
        $section->addTextBreak(1);

        // PENYEDIA
        $section->addText('bersama ini memerintahkan:', []);
        $section->addTextBreak(0.5);

        $penyediaTable = $section->addTable(['borderSize' => 0, 'cellMargin' => 50]);
        
        // Nama Penyedia (Nama Perusahaan dari tabel dipas)
        $penyediaTable->addRow();
        $penyediaTable->addCell(2000)->addText('Nama Penyedia', ['bold' => true]);
        $penyediaTable->addCell(200)->addText(':');
        $penyediaTable->addCell(6000)->addText($pemesanan->rekanan->nama_perusahaan ?? $pemesanan->rekanan_nama ?? '-');
        
        // Alamat Penyedia
        $penyediaTable->addRow();
        $penyediaTable->addCell(2000)->addText('Alamat Penyedia', ['bold' => true]);
        $penyediaTable->addCell(200)->addText(':');
        $penyediaTable->addCell(6000)->addText($pemesanan->rekanan->alamat ?? $pemesanan->rekanan_alamat ?? '-');
        
        // Diwakili oleh (Nama Rekanan/Penanggung Jawab)
        $penyediaTable->addRow();
        $penyediaTable->addCell(2000)->addText('Diwakili oleh', ['bold' => true]);
        $penyediaTable->addCell(200)->addText(':');
        $penyediaTable->addCell(6000)->addText($pemesanan->rekanan->nama_rekanan ?? $pemesanan->rekanan_penanggung_jawab ?? '-');

        $section->addTextBreak(0.5);
        $section->addText('selanjutnya disebut sebagai Penyedia;', ['italic' => true]);
        $section->addTextBreak(0.5);
        $section->addText('untuk menyediakan barang dengan memperhatikan ketentuan-ketentuan sebagai berikut:');
        $section->addTextBreak(1);
    
         // Sebelum menambahkan tabel rincian, tambahkan page break
        $section->addPageBreak();

        // 1. RINCIAN PEMBELIAN
        $section->addText('1. Rincian Pembelian :', ['bold' => true]);
        $section->addTextBreak(0.5);

        // Tabel Rincian
        $tableStyle = [
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 80,
            'alignment' => Jc::CENTER
        ];
        
        $firstRowStyle = ['bgColor' => 'F2F2F2'];
        $phpWord->addTableStyle('rincianTable', $tableStyle, $firstRowStyle);
        $rincianTable = $section->addTable('rincianTable');
        
        // Header Tabel
        $rincianTable->addRow();
        $rincianTable->addCell(1000)->addText('No', ['bold' => true], ['alignment' => Jc::CENTER]);
        $rincianTable->addCell(4000)->addText('Nama Barang', ['bold' => true], ['alignment' => Jc::CENTER]);
        $rincianTable->addCell(1500)->addText('Kuantitas', ['bold' => true], ['alignment' => Jc::CENTER]);
        $rincianTable->addCell(2000)->addText('Harga (Rp)', ['bold' => true], ['alignment' => Jc::CENTER]);
        $rincianTable->addCell(2000)->addText('Total (Rp)', ['bold' => true], ['alignment' => Jc::CENTER]);
        
        // Isi Tabel - Konversi ke float untuk number_format
        $nilaiPerNomor = (float)($pemesanan->nilai_per_nomor ?? 0);
        $totalNilai = (float)($pemesanan->total_nilai ?? 0);
        $jumlahNomor = (int)($pemesanan->jumlah_nomor ?? 0);
        
        $rincianTable->addRow();
        $rincianTable->addCell(1000)->addText('1', null, ['alignment' => Jc::CENTER]);
        $rincianTable->addCell(4000)->addText('Pengadaan Pulsa', null, ['alignment' => Jc::START]);
        $rincianTable->addCell(1500)->addText($jumlahNomor . ' paket', null, ['alignment' => Jc::CENTER]);
        $rincianTable->addCell(2000)->addText('Rp ' . number_format($nilaiPerNomor, 0, ',', '.'), null, ['alignment' => Jc::RIGHT]);
        $rincianTable->addCell(2000)->addText('Rp ' . number_format($totalNilai, 0, ',', '.'), null, ['alignment' => Jc::RIGHT]);
        
        // Baris Total
        $rincianTable->addRow();
        $rincianTable->addCell(1000)->addText('');
        $rincianTable->addCell(4000)->addText('');
        $rincianTable->addCell(1500)->addText('');
        $rincianTable->addCell(2000)->addText('Total', ['bold' => true], ['alignment' => Jc::END]);
        $rincianTable->addCell(2000)->addText('Rp ' . number_format($totalNilai, 0, ',', '.'), ['bold' => true], ['alignment' => Jc::RIGHT]);

        $section->addTextBreak(0.5);
        $section->addText('Harga sudah termasuk pajak - pajak', ['italic' => true]);
        $section->addTextBreak(1);

        // 2. Syarat-syarat pekerjaan
        $section->addText('2. Syarat-syarat pekerjaan: sesuai dengan persyaratan dan ketentuan kontrak;');
        $section->addTextBreak(0.5);

        // 3. Jangka Waktu pekerjaan
        Carbon::setLocale('id');
        $tanggalMulai = Carbon::parse($pemesanan->created_at)->translatedFormat('d F Y');
        $tanggalAkhir = Carbon::parse($pemesanan->created_at)->addDays(10)->translatedFormat('d F Y');
        $section->addText('3. Jangka waktu pekerjaan: terhitung sejak tanggal ' . $tanggalMulai . ' s.d ' . $tanggalAkhir);
        $section->addTextBreak(0.5);

        // 4. Lokasi Pekerjaan
        $section->addText('4. Lokasi Pekerjaan : Kantor BPS Kota Sukabumi, Jl. Selabintana no 14 Sukabumi');
        $section->addTextBreak(0.5);

        // 5. Pembayaran
        $section->addText('5. Pembayaran : dilakukan maksimal 10 hari setelah pekerjaan selesai dan bukti penagihan dinyatakan lengkap oleh PPK BPS Kota Sukabumi.');
        $section->addTextBreak(0.5);

        // 6. Denda
        $section->addText('6. Denda: Terhadap setiap hari keterlambatan penyelesaian pekerjaan akan dikenakan denda keterlambatan sebesar 1/1000 (satu per seribu) dari nilai kontrak atau bagian tertentu dari nilai kontrak sebelum PPN sesuai dengan syarat-syarat umum kontrak.');
        $section->addTextBreak(2);

        // TANDA TANGAN
        $tandaTanganTable = $section->addTable(['borderSize' => 0, 'cellMargin' => 100]);
        $tandaTanganTable->addRow();
        
        // Kolom Kiri (Pemesan)
        $cellKiri = $tandaTanganTable->addCell(6000);
        $cellKiri->addText('Sukabumi, ' . Carbon::parse($pemesanan->created_at)->translatedFormat('d F Y'), null, ['alignment' => Jc::CENTER]);
        $cellKiri->addTextBreak(0.5);
        $cellKiri->addText('Untuk dan atas nama Pengguna Barang/Jasa', null, ['alignment' => Jc::CENTER]);
        $cellKiri->addText('Badan Pusat Statistik Kota Sukabumi', null, ['alignment' => Jc::CENTER]);
        $cellKiri->addTextBreak(2);
        $cellKiri->addText($pbj->name ?? $pemesanan->user->name ?? '-', ['bold' => true], ['alignment' => Jc::CENTER]);
        $cellKiri->addText('NIP. ' . ($pbj->nip ?? $pemesanan->user->nip ?? '-'), null, ['alignment' => Jc::CENTER]);
        
        // Kolom Kanan (Penyedia)
        $cellKanan = $tandaTanganTable->addCell(6000);
        $cellKanan->addText('Menerima dan Menyetujui', null, ['alignment' => Jc::CENTER]);
        $cellKanan->addTextBreak(0.5);
        $cellKanan->addText('Untuk dan atas nama', null, ['alignment' => Jc::CENTER]);
        
        // Nama Perusahaan
        $cellKanan->addText($pemesanan->rekanan->nama_perusahaan ?? $pemesanan->rekanan_nama ?? '-', ['bold' => true], ['alignment' => Jc::CENTER]);
        $cellKanan->addTextBreak(2);
        
        // Nama Rekanan (Penanggung Jawab)
        $cellKanan->addText($pemesanan->rekanan->nama_rekanan ?? $pemesanan->rekanan_penanggung_jawab ?? '-', ['bold' => true], ['alignment' => Jc::CENTER]);
        
        // Jabatan
        $jabatan = '';
        if ($pemesanan->rekanan) {
            $jabatan = $pemesanan->rekanan->jabatan_penanggung_jawab ?? '';
        }
        $cellKanan->addText($jabatan, null, ['alignment' => Jc::CENTER]);

        // SIMPAN FILE DENGAN NAMA YANG AMAN
        // Bersihkan nomor surat dari karakter yang tidak diizinkan
        $nomorSuratBersih = preg_replace('/[\/\\\\]/', '-', $pemesanan->nomor_surat_permintaan);
        
        // Buat nama file yang aman
        $filename = 'Surat_Pesanan_' . $nomorSuratBersih . '.docx';
        
        // Simpan ke temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'PHPWord');
        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tempFile);

        // Download file
        return response()->download($tempFile, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }
}
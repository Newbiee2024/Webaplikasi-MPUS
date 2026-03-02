<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Pesanan</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            line-height: 1.5;
            margin: 2cm;
            font-size: 12pt;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .logo-text {
            font-size: 20pt;
            font-weight: bold;
            color: #003366;
            margin-bottom: 5px;
            letter-spacing: 2px;
        }
        .instansi h1 {
            margin: 0;
            font-size: 18pt;
            font-weight: bold;
        }
        .instansi h2 {
            margin: 0;
            font-size: 16pt;
            font-weight: bold;
        }
        .instansi p {
            margin: 2px 0;
            font-size: 10pt;
            font-style: italic;
        }
        .garis {
            border-bottom: 2px solid #333;
            margin: 15px 0;
            width: 100%;
        }
        .judul-surat {
            text-align: center;
            margin: 20px 0;
        }
        .judul-surat h1 {
            margin: 0;
            font-size: 18pt;
            font-weight: bold;
        }
        .judul-surat h2 {
            margin: 0;
            font-size: 14pt;
            font-weight: normal;
        }
        .judul-surat .nomor {
            margin: 5px 0;
            font-size: 12pt;
            font-weight: bold;
        }
        .paket-pekerjaan {
            margin: 15px 0;
            font-weight: bold;
            font-size: 12pt;
        }
        .section-title {
            font-weight: bold;
            margin: 10px 0 5px 0;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin: 5px 0 15px 0;
        }
        .info-table td {
            padding: 3px 5px;
            vertical-align: top;
        }
        .info-table .label {
            width: 150px;
            font-weight: bold;
        }
        .info-table .separator {
            width: 20px;
        }
        .page-break {
            page-break-before: always;
        }
        .rincian-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            border: 1px solid #000;
            page-break-inside: avoid;
        }
        .rincian-section {
            page-break-inside: avoid;
        }
        .rincian-table th {
            background-color: #f2f2f2;
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
            font-weight: bold;
        }
        .rincian-table td {
            border: 1px solid #000;
            padding: 8px;
            vertical-align: top;
        }
        .text-left {
            text-align: left;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .total-row td {
            font-weight: bold;
            background-color: #f2f2f2;
        }
        .keterangan {
            font-style: italic;
            margin: 5px 0 20px 0;
        }
        .ketentuan {
            margin: 15px 0;
        }
        .ketentuan p {
            margin: 5px 0;
        }
        
        /* TANDA TANGAN - DIPERBAIKI */
        .tanda-tangan {
            margin-top: 30px;
            width: 100%;
        }

        .tanda-tangan table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .tanda-tangan td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 5px 15px;
        }

        .signature-left, .signature-right {
            line-height: 1.4;
        }

        .signature-date {
            margin-bottom: 5px;
            font-weight: normal;
        }

        .signature-title {
            margin: 2px 0;
            font-size: 12pt;
        }

        .signature-address {
            margin: 2px 0 15px 0;
            font-size: 12pt;
        }

        .signature-company {
            margin: 2px 0 15px 0;
            font-weight: bold;
            font-size: 12pt;
        }

        .signature-space {
            height: 40px;
        }

        .signature-name {
            font-weight: bold;
            margin: 2px 0;
            font-size: 12pt;
        }

        .signature-nip {
            font-size: 11pt;
            margin-top: 2px;
        }

        .signature-position {
            margin-top: 2px;
            font-size: 11pt;
        }
    </style>
</head>
<body>
    <!-- HEADER dengan TEKS, tanpa logo gambar -->
    <div class="header">
        <div class="logo-text"> BPS</div>
        <div class="instansi">
            <h1>BADAN PUSAT STATISTIK</h1>
            <h2>KOTA SUKABUMI</h2>
            <p>Jl. Selabintana No. 14 Kota Sukabumi</p>
            <p>________________________</p>
        </div>
    </div>

    <div class="garis"></div>

    <!-- JUDUL SURAT -->
    <div class="judul-surat">
        <h1>SURAT PESANAN</h1>
        <h2>(PURCHASE ORDER)</h2>
        <div class="nomor">Nomor : {{ $pemesanan->nomor_surat_permintaan }}</div>
    </div>

    <!-- Paket Pekerjaan -->
    <div class="paket-pekerjaan">
        Paket Pekerjaan : {{ $pemesanan->judul_pengajuan }}
    </div>

    <!-- PEMESAN -->
    <div class="section-title">Yang bertanda tangan di bawah ini:</div>
    
    <table class="info-table">
        <tr>
            <td class="label">Nama</td>
            <td class="separator">:</td>
            <td>{{ $pbj->name ?? $pemesanan->user->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Jabatan</td>
            <td class="separator">:</td>
            <td>Pejabat Pengadaan BPS Kota Sukabumi</td>
        </tr>
        <tr>
            <td class="label">Alamat</td>
            <td class="separator">:</td>
            <td>Jl. Selabintana no 14 Kota Sukabumi</td>
        </tr>
    </table>

    <p><i>dalam hal ini mewakili Pengguna Barang/Jasa pada Badan Pusat Statistik Kota Sukabumi selanjutnya disebut sebagai Pemesan;</i></p>

    <!-- PENYEDIA -->
    <div class="section-title">bersama ini memerintahkan:</div>

    <table class="info-table">
        <tr>
            <td class="label">Nama Penyedia</td>
            <td class="separator">:</td>
            <td>{{ $pemesanan->rekanan->nama_perusahaan ?? $pemesanan->rekanan_nama ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Alamat Penyedia</td>
            <td class="separator">:</td>
            <td>{{ $pemesanan->rekanan->alamat ?? $pemesanan->rekanan_alamat ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Diwakili oleh</td>
            <td class="separator">:</td>
            <td>{{ $pemesanan->rekanan->nama_rekanan ?? $pemesanan->rekanan_penanggung_jawab ?? '-' }}</td>
        </tr>
    </table>

    <p><i>selanjutnya disebut sebagai Penyedia;</i></p>
    <p><i>untuk menyediakan barang dengan memperhatikan ketentuan-ketentuan sebagai berikut:</i></p>

    <!-- Sebelum Rincian Pembelian -->
    <div class="page-break"></div>

    <!-- 1. RINCIAN PEMBELIAN -->
    <div class="rincian-section">
        <div class="section-title">1. Rincian Pembelian :</div>

        <table class="rincian-table">
            <thead>
                <tr>
                    <th width="8%">No</th>
                    <th width="42%">Nama Barang</th>
                    <th width="15%">Kuantitas</th>
                    <th width="17%">Harga (Rp)</th>
                    <th width="18%">Total (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center">1</td>
                    <td>Pengadaan Pulsa</td>
                    <td class="text-center">{{ $jumlahNomor }} paket</td>
                    <td class="text-right">Rp {{ number_format($nilaiPerNomor, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
                </tr>
                <tr class="total-row">
                    <td colspan="4" class="text-right">Total</td>
                    <td class="text-right">Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="keterangan">Harga sudah termasuk pajak - pajak</div>
    </div>

    <!-- KETENTUAN LAINNYA -->
    <div class="ketentuan">
        <p>2. Syarat-syarat pekerjaan: sesuai dengan persyaratan dan ketentuan kontrak;</p>
        <p>3. Jangka waktu pekerjaan: terhitung sejak tanggal {{ $tanggalMulai }} s.d {{ $tanggalAkhir }}</p>
        <p>4. Lokasi Pekerjaan : Kantor BPS Kota Sukabumi, Jl. Selabintana no 14 Sukabumi</p>
        <p>5. Pembayaran : dilakukan maksimal 10 hari setelah pekerjaan selesai dan bukti penagihan dinyatakan lengkap oleh PPK BPS Kota Sukabumi.</p>
        <p>6. Denda: Terhadap setiap hari keterlambatan penyelesaian pekerjaan akan dikenakan denda keterlambatan sebesar 1/1000 (satu per seribu) dari nilai kontrak atau bagian tertentu dari nilai kontrak sebelum PPN sesuai dengan syarat-syarat umum kontrak.</p>
    </div>

    <!-- TANDA TANGAN - DIPERBAIKI -->
    <div class="tanda-tangan">
        <table>
            <tr>
                <td class="signature-left">
                    <div class="signature-date">Sukabumi, {{ $tanggalSukabumi }}</div>
                    <div class="signature-title">Untuk dan atas nama Pengguna</div>
                    <div class="signature-title">Barang/Jasa</div>
                    <div class="signature-address">Badan Pusat Statistik Kota Sukabumi</div>
                    <div class="signature-space"></div>
                    <div class="signature-name">{{ $pbj->name ?? $pemesanan->user->name ?? '-' }}</div>
                    <div class="signature-nip">NIP. {{ $pbj->nip ?? $pemesanan->user->nip ?? '-' }}</div>
                </td>
                <td class="signature-right">
                    <div class="signature-title">Menerima dan Menyetujui</div>
                    <div class="signature-title">Untuk dan atas nama</div>
                    <div class="signature-company">{{ $pemesanan->rekanan->nama_perusahaan ?? $pemesanan->rekanan_nama ?? '-' }}</div>
                    <div class="signature-space"></div>
                    <div class="signature-name">{{ $pemesanan->rekanan->nama_rekanan ?? $pemesanan->rekanan_penanggung_jawab ?? '-' }}</div>
                    <div class="signature-position">{{ $pemesanan->rekanan->jabatan_penanggung_jawab ?? '' }}</div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
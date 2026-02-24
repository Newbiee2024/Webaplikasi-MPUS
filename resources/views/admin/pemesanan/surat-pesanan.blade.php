<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Pesanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 40px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .header h3 {
            margin: 5px 0;
            font-size: 18px;
            color: #666;
        }
        .content {
            margin: 30px 0;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .info-table th, .info-table td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .info-table th {
            background-color: #f5f5f5;
            font-weight: bold;
            width: 30%;
        }
        .footer {
            margin-top: 50px;
        }
        .signature {
            margin-top: 80px;
            width: 300px;
            float: right;
            text-align: center;
        }
        .clearfix {
            clear: both;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SURAT PESANAN</h1>
        <h3>Nomor: {{ $pemesanan->nomor_surat_permintaan }}</h3>
    </div>

    <div class="content">
        <p>Yang bertanda tangan di bawah ini:</p>
        
        <table class="info-table">
            <tr>
                <th>Nama</th>
                <td>{{ $pemesanan->user->name ?? '-' }}</td>
            </tr>
            <tr>
                <th>NIP</th>
                <td>{{ $pemesanan->user->nip ?? '-' }}</td>
            </tr>
            <tr>
                <th>Jabatan</th>
                <td>{{ $pemesanan->user->jabatan ?? '-' }}</td>
            </tr>
        </table>

        <p>Dengan ini memesan kepada:</p>

        <table class="info-table">
            <tr>
                <th>Nama Rekanan</th>
                <td>{{ $pemesanan->rekanan_nama }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $pemesanan->rekanan_alamat }}</td>
            </tr>
            <tr>
                <th>Penanggung Jawab</th>
                <td>{{ $pemesanan->rekanan_penanggung_jawab }}</td>
            </tr>
        </table>

        <p>Untuk melaksanakan pekerjaan sebagai berikut:</p>

        <table class="info-table">
            <tr>
                <th>Judul Pengajuan</th>
                <td>{{ $pemesanan->judul_pengajuan }}</td>
            </tr>
            <tr>
                <th>Program</th>
                <td>{{ $pemesanan->program->uraian_program ?? '-' }}</td>
            </tr>
            <tr>
                <th>Kegiatan</th>
                <td>{{ $pemesanan->kegiatan->uraian_kegiatan ?? '-' }}</td>
            </tr>
            <tr>
                <th>Kuantitas</th>
                <td>{{ $pemesanan->jumlah_nomor }} nomor</td>
            </tr>
            <tr>
                <th>Harga per Kuantitas</th>
                <td>Rp {{ number_format($pemesanan->nilai_per_nomor, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Total Nilai</th>
                <td><strong>Rp {{ number_format($pemesanan->total_nilai, 0, ',', '.') }}</strong></td>
            </tr>
        </table>

        <p>Demikian surat pesanan ini dibuat untuk dapat dilaksanakan dengan sebaik-baiknya.</p>
    </div>

    <div class="footer">
        <div class="signature">
            <p>Jakarta, {{ date('d F Y') }}</p>
            <p>Pejabat Pembuat Komitmen,</p>
            <br><br><br>
            <p><strong>(________________________)</strong></p>
            <p>NIP. ________________</p>
        </div>
        <div class="clearfix"></div>
    </div>
</body>
</html>
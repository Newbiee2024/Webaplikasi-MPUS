<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Lampiran Surat Pesanan</title>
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
        .header h2 {
            margin: 0;
            font-size: 22px;
            color: #333;
        }
        .header h3 {
            margin: 5px 0;
            font-size: 16px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #f5f5f5;
            font-weight: bold;
            text-align: center;
        }
        td {
            vertical-align: top;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .total-row {
            background-color: #e9ecef;
            font-weight: bold;
        }
        .footer {
            margin-top: 50px;
            font-size: 12px;
            color: #666;
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .terbilang {
            font-style: italic;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAMPIRAN SURAT PESANAN</h2>
        <h3>Nomor: {{ $pemesanan->nomor_surat_permintaan }}</h3>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="40%">Uraian</th>
                <th width="10%">Volume</th>
                <th width="10%">Satuan</th>
                <th width="15%">Harga Satuan (Rp)</th>
                <th width="20%">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center">1</td>
                <td>
                    <strong>{{ $pemesanan->judul_pengajuan }}</strong><br>
                    <small>Program: {{ $pemesanan->program->uraian_program ?? '-' }}</small><br>
                    <small>Kegiatan: {{ $pemesanan->kegiatan->uraian_kegiatan ?? '-' }}</small><br>
                    <small>Akun: {{ $pemesanan->akun->kode_akun ?? '-' }} - {{ $pemesanan->akun->uraian_akun ?? '-' }}</small>
                </td>
                <td class="text-center">{{ $pemesanan->jumlah_nomor }}</td>
                <td class="text-center">Nomor</td>
                <td class="text-right">{{ number_format($pemesanan->nilai_per_nomor, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($pemesanan->total_nilai, 0, ',', '.') }}</td>
            </tr>
            
            <!-- Baris Total -->
            <tr class="total-row">
                <td colspan="5" class="text-right"><strong>TOTAL</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($pemesanan->total_nilai, 0, ',', '.') }}</strong></td>
            </tr>
            
            <!-- Baris Terbilang - SEMENTARA DIHAPUS DULU -->
            {{-- 
            <tr>
                <td colspan="6" class="terbilang">
                    <strong>Terbilang:</strong> 
                    {{ terbilang($pemesanan->total_nilai) }} Rupiah
                </td>
            </tr>
            --}}
        </tbody>
    </table>

    <div class="footer">
        <p>Dokumen ini merupakan lampiran yang tidak terpisahkan dari Surat Pesanan Nomor: {{ $pemesanan->nomor_surat_permintaan }}</p>
        <p>Dicetak pada tanggal: {{ date('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
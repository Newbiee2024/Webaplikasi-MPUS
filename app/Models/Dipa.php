<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dipa extends Model
{
    use HasFactory;

    protected $table = 'dipas';

    protected $fillable = [
        'produk',        // ✅ berubah dari 'nomor_dipa'
        'nama_rekanan',  // ✅ berubah dari 'tanggal_dipa' 
        'alamat',        // ✅ berubah dari 'nama_ppk'
        'penanggung_jawab' // ✅ berubah dari 'nip_ppk'
    ];

    // Tidak perlu dates/casts untuk tanggal karena sudah bukan field date
}
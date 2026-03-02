<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dipa extends Model
{
    use HasFactory;

    protected $table = 'dipas';

    protected $fillable = [
        'produk',
        'nama_perusahaan',  
        'nama_rekanan',     
        'alamat',
        'penanggung_jawab',
        'jabatan_penanggung_jawab'  
    ];
}
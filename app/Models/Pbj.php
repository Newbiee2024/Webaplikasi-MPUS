<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pbj extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'nip',
        'nomor_dipa',      
        'tanggal_dipa',   
    ];

    protected $table = 'pbjs'; 
    
    // Tambahkan ini untuk mengkonversi tanggal_dipa menjadi objek Carbon
    protected $casts = [
        'tanggal_dipa' => 'date',
    ];
}
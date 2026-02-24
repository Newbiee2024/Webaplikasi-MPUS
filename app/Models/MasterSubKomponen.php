<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterSubKomponen extends Model
{
    use HasFactory;

    protected $fillable = [
        'komponen_id',
        'kode_sub_komponen',
        'uraian_sub_komponen'
    ];

    // Relasi ke Komponen
    public function komponen()
    {
        return $this->belongsTo(MasterKomponen::class, 'komponen_id');
    }

    // Relasi ke Akun
    public function akuns()
    {
        return $this->hasMany(MasterAkun::class, 'sub_komponen_id');
    }
}
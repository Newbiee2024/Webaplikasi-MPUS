<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterAkun extends Model
{
    use HasFactory;

    protected $fillable = [
        'sub_komponen_id',
        'kode_akun',
        'uraian_akun'
    ];

    // Relasi ke SubKomponen
    public function subKomponen()
    {
        return $this->belongsTo(MasterSubKomponen::class, 'sub_komponen_id');
    }

    // Relasi ke Detil
    public function detils()
    {
        return $this->hasMany(MasterDetil::class, 'akun_id');
    }
}
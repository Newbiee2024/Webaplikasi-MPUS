<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_program',
        'uraian_program'
    ];

    // Relasi ke Kegiatan (one to many)
    public function kegiatans()
    {
        return $this->hasMany(MasterKegiatan::class, 'program_id');
    }
}
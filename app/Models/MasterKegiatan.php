<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterKegiatan extends Model
{
    use HasFactory;

    protected $table = 'master_kegiatans';

    protected $fillable = [
        'program_id',
        'kode_kegiatan',
        'uraian_kegiatan',
        'is_downloaded'
    ];

    // Relasi ke Program
    public function program()
    {
        return $this->belongsTo(MasterProgram::class, 'program_id');
    }

    // Relasi ke Output
    public function outputs()
    {
        return $this->hasMany(MasterOutput::class, 'kegiatan_id');
    }
}
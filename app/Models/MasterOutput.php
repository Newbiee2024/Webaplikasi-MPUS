<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterOutput extends Model
{
    use HasFactory;

    protected $fillable = [
        'kegiatan_id',
        'kode_output',
        'uraian_output'
    ];

    // Relasi ke Kegiatan
    public function kegiatan()
    {
        return $this->belongsTo(MasterKegiatan::class, 'kegiatan_id');
    }

    // Relasi ke SubOutput
    public function subOutputs()
    {
        return $this->hasMany(MasterSubOutput::class, 'output_id');
    }
}
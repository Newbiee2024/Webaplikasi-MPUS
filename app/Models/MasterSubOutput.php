<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterSubOutput extends Model
{
    use HasFactory;

    protected $fillable = [
        'output_id',
        'kode_sub_output',
        'uraian_sub_output'
    ];

    // Relasi ke Output
    public function output()
    {
        return $this->belongsTo(MasterOutput::class, 'output_id');
    }

    // Relasi ke Komponen
    public function komponens()
    {
        return $this->hasMany(MasterKomponen::class, 'sub_output_id');
    }
}
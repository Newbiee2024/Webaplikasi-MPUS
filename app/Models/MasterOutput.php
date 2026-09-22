<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\CheckUsageInPulsaRequests;

class MasterOutput extends Model
{
    use HasFactory, SoftDeletes, CheckUsageInPulsaRequests;

    protected $fillable = [
        'kegiatan_id',
        'kode_output',
        'uraian_output'
    ];

    protected $dates = ['deleted_at'];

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
    
    // Tambahkan method ini
    public function hasChildData()
    {
        return $this->subOutputs()->count() > 0;
    }
}
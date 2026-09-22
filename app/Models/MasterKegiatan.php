<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\CheckUsageInPulsaRequests;

class MasterKegiatan extends Model
{
    use HasFactory, SoftDeletes, CheckUsageInPulsaRequests;

    protected $table = 'master_kegiatans';

    protected $fillable = [
        'program_id',
        'kode_kegiatan',
        'uraian_kegiatan',
        'is_downloaded'
    ];

    protected $dates = ['deleted_at'];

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
    
    // Tambahkan method ini
    public function hasChildData()
    {
        return $this->outputs()->count() > 0;
    }
}
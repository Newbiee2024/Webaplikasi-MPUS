<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Tambahkan
use App\Traits\CheckUsageInPulsaRequests; // Tambahkan

class MasterProgram extends Model
{
    use HasFactory, SoftDeletes, CheckUsageInPulsaRequests;

    protected $fillable = [
        'kode_program',
        'uraian_program'
    ];

    protected $dates = ['deleted_at']; // Tambahkan untuk soft delete

    // Relasi ke Kegiatan (one to many)
    public function kegiatans()
    {
        return $this->hasMany(MasterKegiatan::class, 'program_id');
    }
    
    // Tambahkan method ini
    public function hasChildData()
    {
        return $this->kegiatans()->count() > 0;
    }
}
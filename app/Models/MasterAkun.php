<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\CheckUsageInPulsaRequests;

class MasterAkun extends Model
{
    use HasFactory, SoftDeletes, CheckUsageInPulsaRequests;

    protected $fillable = [
        'sub_komponen_id',
        'kode_akun',
        'uraian_akun'
    ];

    protected $dates = ['deleted_at'];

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
    
    // Tambahkan method ini
    public function hasChildData()
    {
        return $this->detils()->count() > 0;
    }
}
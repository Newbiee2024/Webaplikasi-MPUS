<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\CheckUsageInPulsaRequests;

class MasterSubKomponen extends Model
{
    use HasFactory, SoftDeletes, CheckUsageInPulsaRequests;

    protected $fillable = [
        'komponen_id',
        'kode_sub_komponen',
        'uraian_sub_komponen'
    ];

    protected $dates = ['deleted_at'];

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
    
    // Tambahkan method ini
    public function hasChildData()
    {
        return $this->akuns()->count() > 0;
    }
}
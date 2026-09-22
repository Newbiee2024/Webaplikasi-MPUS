<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\CheckUsageInPulsaRequests;

class MasterKomponen extends Model
{
    use HasFactory, SoftDeletes, CheckUsageInPulsaRequests;

    protected $fillable = [
        'sub_output_id',
        'kode_komponen',
        'uraian_komponen'
    ];

    protected $dates = ['deleted_at'];

    // Relasi ke SubOutput
    public function subOutput()
    {
        return $this->belongsTo(MasterSubOutput::class, 'sub_output_id');
    }

    // Relasi ke SubKomponen
    public function subKomponens()
    {
        return $this->hasMany(MasterSubKomponen::class, 'komponen_id');
    }
    
    // Tambahkan method ini
    public function hasChildData()
    {
        return $this->subKomponens()->count() > 0;
    }
}
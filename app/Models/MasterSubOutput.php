<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\CheckUsageInPulsaRequests;

class MasterSubOutput extends Model
{
    use HasFactory, SoftDeletes, CheckUsageInPulsaRequests;

    protected $fillable = [
        'output_id',
        'kode_sub_output',
        'uraian_sub_output'
    ];

    protected $dates = ['deleted_at'];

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
    
    // Tambahkan method ini
    public function hasChildData()
    {
        return $this->komponens()->count() > 0;
    }
}
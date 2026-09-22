<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\CheckUsageInPulsaRequests;

class MasterDetil extends Model
{
    use HasFactory, SoftDeletes, CheckUsageInPulsaRequests;

    protected $fillable = [
        'akun_id',
        'uraian_detil'
    ];

    protected $dates = ['deleted_at'];

    // Relasi dengan Akun
    public function akun()
    {
        return $this->belongsTo(MasterAkun::class, 'akun_id');
    }
    
    // Detil tidak memiliki child, jadi return false
    public function hasChildData()
    {
        return false;
    }

    // Relasi hirarki ke atas (tetap dipertahankan)
    public function getHierarchyAttribute()
    {
        $akun = $this->akun;
        $subKomponen = $akun->subKomponen;
        $komponen = $subKomponen->komponen;
        $subOutput = $komponen->subOutput;
        $output = $subOutput->output;
        $kegiatan = $output->kegiatan;
        $program = $kegiatan->program;

        return [
            'program' => $program->uraian_program,
            'kegiatan' => $kegiatan->uraian_kegiatan,
            'output' => $output->uraian_output,
            'sub_output' => $subOutput->uraian_sub_output,
            'komponen' => $komponen->uraian_komponen,
            'sub_komponen' => $subKomponen->uraian_sub_komponen,
            'akun' => $akun->uraian_akun,
            'detil' => $this->uraian_detil
        ];
    }
}
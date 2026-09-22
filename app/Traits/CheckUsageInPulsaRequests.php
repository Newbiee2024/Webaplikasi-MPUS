<?php

namespace App\Traits;

use App\Models\PulsaRequest;

trait CheckUsageInPulsaRequests
{
    /**
     * Cek apakah data ini digunakan dalam pengajuan pulsa
     * @return bool
     */
    public function isUsedInPulsaRequests()
    {
        $modelType = $this->getTable();
        
        switch ($modelType) {
            case 'master_programs':
                return PulsaRequest::where('program_id', $this->id)->exists();
                
            case 'master_kegiatans':
                return PulsaRequest::where('kegiatan_id', $this->id)->exists();
                
            case 'master_outputs':
                return PulsaRequest::where('output_id', $this->id)->exists();
                
            case 'master_sub_outputs':
                return PulsaRequest::where('sub_output_id', $this->id)->exists();
                
            case 'master_komponens':
                return PulsaRequest::where('komponen_id', $this->id)->exists();
                
            case 'master_sub_komponens':
                return PulsaRequest::where('sub_komponen_id', $this->id)->exists();
                
            case 'master_akuns':
                return PulsaRequest::where('akun_id', $this->id)->exists();
                
            case 'master_detils':
                return PulsaRequest::where('detil_id', $this->id)->exists();
                
            default:
                return false;
        }
    }
    
    /**
     * Cek apakah data ini memiliki child data
     * Method ini harus di-override di masing-masing model
     * @return bool
     */
    public function hasChildData()
    {
        return false;
    }
}
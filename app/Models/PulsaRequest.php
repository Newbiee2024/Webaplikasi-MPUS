<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PulsaRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul_pengajuan',
        'nomor_surat_permintaan',
        'program_id',
        'kegiatan_id',
        'output_id',
        'sub_output_id',
        'komponen_id',
        'sub_komponen_id',
        'akun_id',
        'detil_id',
        'jumlah_nomor',
        'nilai_per_nomor',
        'total_nilai',
        'dokumen_pendukung',
        'status',
        'notes',
        'alasan_penolakan',      // Tambahkan
        'rekanan_id',             // Tambahkan
        'rekanan_nama',           // Tambahkan
        'rekanan_alamat',         // Tambahkan
        'rekanan_penanggung_jawab' // Tambahkan
    ];

    protected $casts = [
        'nilai_per_nomor' => 'decimal:2',
        'total_nilai' => 'decimal:2',
    ];

    // Relationship dengan user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship dengan rekanan
    public function rekanan()
    {
        return $this->belongsTo(Dipa::class, 'rekanan_id');
    }

    // Relationship dengan master data
    public function program()
    {
        return $this->belongsTo(MasterProgram::class, 'program_id');
    }

    public function kegiatan()
    {
        return $this->belongsTo(MasterKegiatan::class, 'kegiatan_id');
    }

    public function output()
    {
        return $this->belongsTo(MasterOutput::class, 'output_id');
    }

    public function subOutput()
    {
        return $this->belongsTo(MasterSubOutput::class, 'sub_output_id');
    }

    public function komponen()
    {
        return $this->belongsTo(MasterKomponen::class, 'komponen_id');
    }

    public function subKomponen()
    {
        return $this->belongsTo(MasterSubKomponen::class, 'sub_komponen_id');
    }

    public function akun()
    {
        return $this->belongsTo(MasterAkun::class, 'akun_id');
    }

    public function detil()
    {
        return $this->belongsTo(MasterDetil::class, 'detil_id');
    }

    // Scope untuk status
    public function scopeDiajukan($query)
    {
        return $query->where('status', 'diajukan');
    }

    public function scopeDisetujui($query)
    {
        return $query->where('status', 'disetujui');
    }

    public function scopeDitolak($query)
    {
        return $query->where('status', 'ditolak');
    }
}
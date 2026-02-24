<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'pemesan',
        'uraian_detil',
        'status_download'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'status_download' => 'boolean'
    ];
}
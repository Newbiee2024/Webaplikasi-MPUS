<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pbj extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'nip',
    ];

    protected $table = 'pbjs'; // PASTIKAN INI
}
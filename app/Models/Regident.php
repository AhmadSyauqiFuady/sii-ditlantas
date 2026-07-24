<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Regident extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'jenis_layanan',
        'tanggal',
        'keterangan',
    ];
}
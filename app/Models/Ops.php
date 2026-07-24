<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ops extends Model
{
    use HasFactory;

    protected $table = 'ops';

    protected $fillable = [
        'nama_operasi',
        'tanggal_mulai',
        'tanggal_selesai',
        'penanggung_jawab',
        'status',
        'keterangan',
    ];
}
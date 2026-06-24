<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jalur extends Model
{
    use HasFactory;

    protected $table = 'jalur';

    protected $fillable = [
        'nama_jalur',
        'jenis_jalur',
        'koordinat',
        'keterangan',
    ];

    protected $casts = [
        'koordinat' => 'array',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Wilayah extends Model
{
    use HasFactory;

    protected $table = 'wilayah';

    protected $fillable = [
        'nama_wilayah',
        'tingkat_risiko',
        'jenis_bencana',
        'koordinat',
        'keterangan',
    ];

    protected $casts = [
        'koordinat' => 'array',
    ];
}

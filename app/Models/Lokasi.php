<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lokasi extends Model
{
    use HasFactory;

    protected $table = 'lokasi';

    protected $fillable = [
        'nama_lokasi',
        'jenis_bencana',
        'latitude',
        'longitude',
        'tanggal_kejadian',
        'keterangan',
        'foto',
    ];

    protected $casts = [
        'latitude'         => 'float',
        'longitude'        => 'float',
        'tanggal_kejadian' => 'date',
    ];
}

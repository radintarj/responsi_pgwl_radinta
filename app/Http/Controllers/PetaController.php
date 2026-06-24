<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use App\Models\Jalur;
use App\Models\Wilayah;

class PetaController extends Controller
{
    public function index()
    {
        $lokasi  = Lokasi::all();
        $jalur   = Jalur::all();
        $wilayah = Wilayah::all();
        return view('peta', compact('lokasi', 'jalur', 'wilayah'));
    }

    public function dashboard()
    {
        $stats = [
            'total_lokasi'       => Lokasi::count(),
            'total_jalur'        => Jalur::count(),
            'total_wilayah'      => Wilayah::count(),
            'risiko_tinggi'      => Wilayah::where('tingkat_risiko', 'tinggi')->count(),
            'risiko_sedang'      => Wilayah::where('tingkat_risiko', 'sedang')->count(),
            'risiko_rendah'      => Wilayah::where('tingkat_risiko', 'rendah')->count(),
            'bencana_per_jenis'  => Lokasi::selectRaw('jenis_bencana, count(*) as total')
                                        ->groupBy('jenis_bencana')->get(),
            'lokasi_terbaru'     => Lokasi::latest()->take(5)->get(),
        ];
        return view('dashboard', compact('stats'));
    }
}

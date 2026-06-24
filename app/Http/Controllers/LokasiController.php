<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LokasiController extends Controller
{
    public function index()
    {
        $lokasi = Lokasi::orderBy('created_at', 'desc')->get();
        return view('lokasi.index', compact('lokasi'));
    }

    public function create()
    {
        return view('lokasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lokasi'     => 'required|string|max:255',
            'jenis_bencana'   => 'required|string',
            'latitude'        => 'required|numeric',
            'longitude'       => 'required|numeric',
            'tanggal_kejadian'=> 'nullable|date',
            'keterangan'      => 'nullable|string',
            'foto'            => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('lokasi', 'public');
        }

        Lokasi::create($data);
        return redirect()->route('lokasi.index')->with('success', 'Titik bencana berhasil ditambahkan!');
    }

    public function show(Lokasi $lokasi)
    {
        return view('lokasi.show', compact('lokasi'));
    }

    public function edit(Lokasi $lokasi)
    {
        return view('lokasi.edit', compact('lokasi'));
    }

    public function update(Request $request, Lokasi $lokasi)
    {
        $request->validate([
            'nama_lokasi'     => 'required|string|max:255',
            'jenis_bencana'   => 'required|string',
            'latitude'        => 'required|numeric',
            'longitude'       => 'required|numeric',
            'tanggal_kejadian'=> 'nullable|date',
            'keterangan'      => 'nullable|string',
            'foto'            => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except(['foto', '_token', '_method']);

        if ($request->hasFile('foto')) {
            if ($lokasi->foto) Storage::disk('public')->delete($lokasi->foto);
            $data['foto'] = $request->file('foto')->store('lokasi', 'public');
        }

        $lokasi->update($data);
        return redirect()->route('lokasi.index')->with('success', 'Data titik bencana berhasil diperbarui!');
    }

    public function destroy(Lokasi $lokasi)
    {
        if ($lokasi->foto) Storage::disk('public')->delete($lokasi->foto);
        $lokasi->delete();
        return redirect()->route('lokasi.index')->with('success', 'Data berhasil dihapus!');
    }
}

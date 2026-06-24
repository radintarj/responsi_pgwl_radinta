<?php

namespace App\Http\Controllers;

use App\Models\Wilayah;
use Illuminate\Http\Request;

class WilayahController extends Controller
{
    public function index()
    {
        $wilayah = Wilayah::orderBy('created_at', 'desc')->get();
        return view('wilayah.index', compact('wilayah'));
    }

    public function create()
    {
        return view('wilayah.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_wilayah'   => 'required|string|max:255',
            'tingkat_risiko' => 'required|in:tinggi,sedang,rendah',
            'jenis_bencana'  => 'required|string',
            'koordinat'      => 'required|json',
            'keterangan'     => 'nullable|string',
        ]);

        Wilayah::create($request->all());
        return redirect()->route('wilayah.index')->with('success', 'Wilayah risiko berhasil ditambahkan!');
    }

    public function show(Wilayah $wilayah)
    {
        return view('wilayah.show', compact('wilayah'));
    }

    public function edit(Wilayah $wilayah)
    {
        return view('wilayah.edit', compact('wilayah'));
    }

    public function update(Request $request, Wilayah $wilayah)
    {
        $request->validate([
            'nama_wilayah'   => 'required|string|max:255',
            'tingkat_risiko' => 'required|in:tinggi,sedang,rendah',
            'jenis_bencana'  => 'required|string',
            'koordinat'      => 'required|json',
            'keterangan'     => 'nullable|string',
        ]);

        $wilayah->update($request->except(['_token', '_method']));
        return redirect()->route('wilayah.index')->with('success', 'Data wilayah risiko berhasil diperbarui!');
    }

    public function destroy(Wilayah $wilayah)
    {
        $wilayah->delete();
        return redirect()->route('wilayah.index')->with('success', 'Data berhasil dihapus!');
    }
}

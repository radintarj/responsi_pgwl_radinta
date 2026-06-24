<?php

namespace App\Http\Controllers;

use App\Models\Jalur;
use Illuminate\Http\Request;

class JalurController extends Controller
{
    public function index()
    {
        $jalur = Jalur::orderBy('created_at', 'desc')->get();
        return view('jalur.index', compact('jalur'));
    }

    public function create()
    {
        return view('jalur.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jalur'  => 'required|string|max:255',
            'jenis_jalur' => 'required|string',
            'koordinat'   => 'required|json',
            'keterangan'  => 'nullable|string',
        ]);

        Jalur::create($request->all());
        return redirect()->route('jalur.index')->with('success', 'Jalur evakuasi berhasil ditambahkan!');
    }

    public function show(Jalur $jalur)
    {
        return view('jalur.show', compact('jalur'));
    }

    public function edit(Jalur $jalur)
    {
        return view('jalur.edit', compact('jalur'));
    }

    public function update(Request $request, Jalur $jalur)
    {
        $request->validate([
            'nama_jalur'  => 'required|string|max:255',
            'jenis_jalur' => 'required|string',
            'koordinat'   => 'required|json',
            'keterangan'  => 'nullable|string',
        ]);

        $jalur->update($request->except(['_token', '_method']));
        return redirect()->route('jalur.index')->with('success', 'Data jalur evakuasi berhasil diperbarui!');
    }

    public function destroy(Jalur $jalur)
    {
        $jalur->delete();
        return redirect()->route('jalur.index')->with('success', 'Data berhasil dihapus!');
    }
}

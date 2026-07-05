<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penduduk;

class PendudukController extends Controller
{
    public function index()
    {
        $penduduk = Penduduk::all();

        return view('penduduk.index', compact('penduduk'));
    }

    public function create()
    {
        return view('penduduk.create');
    }

    public function store(Request $request)
    {
        Penduduk::create([
            'nik'            => $request->nik,
            'nama'           => $request->nama,
            'jenis_kelamin'  => $request->jenis_kelamin,
            'alamat'         => $request->alamat,
            'pekerjaan'      => $request->pekerjaan,
        ]);

        return redirect('/penduduk')
            ->with('success', 'Data penduduk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $penduduk = Penduduk::findOrFail($id);

        return view('penduduk.edit', compact('penduduk'));
    }

    public function update(Request $request, $id)
    {
        $penduduk = Penduduk::findOrFail($id);

        $penduduk->update([
            'nik'            => $request->nik,
            'nama'           => $request->nama,
            'jenis_kelamin'  => $request->jenis_kelamin,
            'alamat'         => $request->alamat,
            'pekerjaan'      => $request->pekerjaan,
        ]);

        return redirect('/penduduk')
            ->with('success', 'Data penduduk berhasil diperbarui');
    }

    public function destroy($id)
    {
        Penduduk::findOrFail($id)->delete();

        return redirect('/penduduk')
            ->with('success', 'Data penduduk berhasil dihapus');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PelayananSurat;

class PelayananSuratController extends Controller
{
    // Menampilkan semua data
    public function index()
    {
        $data = PelayananSurat::orderBy('id', 'desc')->get();

        return view('pelayanan_surat.index', compact('data'));
    }

    // Form tambah data
    public function create()
    {
        return view('pelayanan_surat.create');
    }

    // Simpan data
    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required',
            'nama' => 'required',
            'jenis_surat' => 'required',
            'keperluan' => 'required',
            'tanggal_pengajuan' => 'required',
        ]);

        PelayananSurat::create([
            'nomor_surat' => 'SRT-' . date('YmdHis'),
            'nik' => $request->nik,
            'nama' => $request->nama,
            'jenis_surat' => $request->jenis_surat,
            'keperluan' => $request->keperluan,
            'status' => 'Menunggu',
            'tanggal_pengajuan' => $request->tanggal_pengajuan,
        ]);

        return redirect('/pelayanan-surat')->with('success', 'Data berhasil disimpan');
    }

    // Form edit
    public function edit($id)
    {
        $data = PelayananSurat::findOrFail($id);

        return view('pelayanan_surat.edit', compact('data'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $data = PelayananSurat::findOrFail($id);

        $data->update([
            'nik' => $request->nik,
            'nama' => $request->nama,
            'jenis_surat' => $request->jenis_surat,
            'keperluan' => $request->keperluan,
            'status' => $request->status,
            'tanggal_pengajuan' => $request->tanggal_pengajuan,
        ]);

        return redirect('/pelayanan-surat')->with('success', 'Data berhasil diubah');
    }

    // Hapus data
    public function destroy($id)
    {
        $data = PelayananSurat::findOrFail($id);

        $data->delete();

        return redirect('/pelayanan-surat')->with('success', 'Data berhasil dihapus');
    }

    // Detail data
    public function show($id)
    {
        $data = PelayananSurat::findOrFail($id);

        return view('pelayanan_surat.show', compact('data'));
    }

    // Cetak surat (sementara)
    public function cetak($id)
    {
        $data = PelayananSurat::findOrFail($id);

        return view('pelayanan_surat.cetak', compact('data'));
    }
}
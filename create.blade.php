@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4>Tambah Pelayanan Surat</h4>
        </div>

        <div class="card-body">

            <form action="/pelayanan-surat/store" method="POST">
                @csrf

                <div class="mb-3">
                    <label>NIK</label>
                    <input type="text" name="nik" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Jenis Surat</label>
                    <select name="jenis_surat" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        <option>Surat Keterangan Domisili</option>
                        <option>Surat Keterangan Usaha</option>
                        <option>Surat Keterangan Tidak Mampu</option>
                        <option>Surat Kelahiran</option>
                        <option>Surat Kematian</option>
                        <option>Surat Pindah</option>
                        <option>Surat Pengantar Nikah</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Keperluan</label>
                    <textarea name="keperluan" class="form-control" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label>Tanggal Pengajuan</label>
                    <input type="date" name="tanggal_pengajuan" class="form-control" required>
                </div>

                <button class="btn btn-success">
                    Simpan
                </button>

                <a href="/pelayanan-surat" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

@endsection
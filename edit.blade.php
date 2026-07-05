@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-warning text-dark">
            <h4>Edit Pelayanan Surat</h4>
        </div>

        <div class="card-body">

            <form action="/pelayanan-surat/update/{{ $data->id }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>NIK</label>
                    <input type="text" name="nik" class="form-control" value="{{ $data->nik }}" required>
                </div>

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" value="{{ $data->nama }}" required>
                </div>

                <div class="mb-3">
                    <label>Jenis Surat</label>
                    <select name="jenis_surat" class="form-control">

                        <option {{ $data->jenis_surat=='Surat Keterangan Domisili' ? 'selected' : '' }}>
                            Surat Keterangan Domisili
                        </option>

                        <option {{ $data->jenis_surat=='Surat Keterangan Usaha' ? 'selected' : '' }}>
                            Surat Keterangan Usaha
                        </option>

                        <option {{ $data->jenis_surat=='Surat Keterangan Tidak Mampu' ? 'selected' : '' }}>
                            Surat Keterangan Tidak Mampu
                        </option>

                        <option {{ $data->jenis_surat=='Surat Kelahiran' ? 'selected' : '' }}>
                            Surat Kelahiran
                        </option>

                        <option {{ $data->jenis_surat=='Surat Kematian' ? 'selected' : '' }}>
                            Surat Kematian
                        </option>

                        <option {{ $data->jenis_surat=='Surat Pindah' ? 'selected' : '' }}>
                            Surat Pindah
                        </option>

                        <option {{ $data->jenis_surat=='Surat Pengantar Nikah' ? 'selected' : '' }}>
                            Surat Pengantar Nikah
                        </option>

                    </select>

                </div>

                <div class="mb-3">
                    <label>Keperluan</label>
                    <textarea name="keperluan" class="form-control" rows="4">{{ $data->keperluan }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option {{ $data->status=='Menunggu' ? 'selected' : '' }}>
                            Menunggu
                        </option>

                        <option {{ $data->status=='Diproses' ? 'selected' : '' }}>
                            Diproses
                        </option>

                        <option {{ $data->status=='Selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>

                        <option {{ $data->status=='Ditolak' ? 'selected' : '' }}>
                            Ditolak
                        </option>

                    </select>

                </div>

                <div class="mb-3">
                    <label>Tanggal Pengajuan</label>
                    <input type="date"
                           name="tanggal_pengajuan"
                           class="form-control"
                           value="{{ $data->tanggal_pengajuan }}">
                </div>

                <button class="btn btn-primary">
                    Update
                </button>

                <a href="/pelayanan-surat" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

@endsection
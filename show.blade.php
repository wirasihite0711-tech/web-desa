@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-info text-white">
            <h4>Detail Pelayanan Surat</h4>
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="250">Nomor Surat</th>
                    <td>{{ $data->nomor_surat }}</td>
                </tr>

                <tr>
                    <th>NIK</th>
                    <td>{{ $data->nik }}</td>
                </tr>

                <tr>
                    <th>Nama</th>
                    <td>{{ $data->nama }}</td>
                </tr>

                <tr>
                    <th>Jenis Surat</th>
                    <td>{{ $data->jenis_surat }}</td>
                </tr>

                <tr>
                    <th>Keperluan</th>
                    <td>{{ $data->keperluan }}</td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>{{ $data->status }}</td>
                </tr>

                <tr>
                    <th>Tanggal Pengajuan</th>
                    <td>{{ $data->tanggal_pengajuan }}</td>
                </tr>

            </table>

            <a href="/pelayanan-surat" class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </div>

</div>

@endsection
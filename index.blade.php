@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-success text-white">

            <div class="d-flex justify-content-between">

                <h4>
                    Pelayanan Surat Desa Sirajaoloan
                </h4>

                <a href="/pelayanan-surat/create" class="btn btn-light">
                    + Tambah Surat
                </a>

            </div>

        </div>

        <div class="card-body">

            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif

            <table class="table table-bordered table-hover">

                <thead class="table-success">

                    <tr>

                        <th>No</th>

                        <th>No Surat</th>

                        <th>NIK</th>

                        <th>Nama</th>

                        <th>Jenis Surat</th>

                        <th>Keperluan</th>

                        <th>Status</th>

                        <th>Tanggal</th>

                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($data as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->nomor_surat }}</td>

                        <td>{{ $item->nik }}</td>

                        <td>{{ $item->nama }}</td>

                        <td>{{ $item->jenis_surat }}</td>

                        <td>{{ $item->keperluan }}</td>

                        <td>

                            @if($item->status=='Menunggu')

                                <span class="badge bg-warning">
                                    Menunggu
                                </span>

                            @elseif($item->status=='Diproses')

                                <span class="badge bg-primary">
                                    Diproses
                                </span>

                            @elseif($item->status=='Selesai')

                                <span class="badge bg-success">
                                    Selesai
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    Ditolak
                                </span>

                            @endif

                        </td>

                        <td>{{ $item->tanggal_pengajuan }}</td>

                        <td>

                            <a href="/pelayanan-surat/edit/{{ $item->id }}" class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <a href="/pelayanan-surat/delete/{{ $item->id }}" class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin ingin menghapus data ini?')">

                                Hapus

                            </a>

                            <a href="/pelayanan-surat/cetak/{{ $item->id }}" class="btn btn-success btn-sm">

                                Cetak

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="9" class="text-center">

                            Belum ada data pelayanan surat.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
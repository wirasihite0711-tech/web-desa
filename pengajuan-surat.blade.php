@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Pengajuan Surat</h2>
    <form>
        <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text" class="form-control">
        </div>

        <div class="mb-3">
            <label>NIK</label>
            <input type="text" class="form-control">
        </div>

        <div class="mb-3">
            <label>Jenis Surat</label>
            <select class="form-control">
                <option>Surat Domisili</option>
                <option>Surat Usaha</option>
                <option>Surat Tidak Mampu</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Kirim Pengajuan
        </button>
    </form>
</div>
@endsection
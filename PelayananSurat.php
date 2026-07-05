<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelayananSurat extends Model
{
    protected $table = 'pelayanan_surats';

    protected $fillable = [
        'nomor_surat',
        'nik',
        'nama',
        'jenis_surat',
        'keperluan',
        'status',
        'tanggal_pengajuan',
    ];
}
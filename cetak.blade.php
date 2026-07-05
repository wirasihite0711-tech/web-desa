<!DOCTYPE html>
<html>
<head>
    <title>Cetak Pelayanan Surat</title>

    <style>

        body{
            font-family: Arial;
            margin:40px;
        }

        h2{
            text-align:center;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        td{
            padding:8px;
            border:1px solid black;
        }

    </style>

</head>

<body onload="window.print()">

<h2>PELAYANAN SURAT</h2>

<table>

<tr>
<td>Nomor Surat</td>
<td>{{ $data->nomor_surat }}</td>
</tr>

<tr>
<td>NIK</td>
<td>{{ $data->nik }}</td>
</tr>

<tr>
<td>Nama</td>
<td>{{ $data->nama }}</td>
</tr>

<tr>
<td>Jenis Surat</td>
<td>{{ $data->jenis_surat }}</td>
</tr>

<tr>
<td>Keperluan</td>
<td>{{ $data->keperluan }}</td>
</tr>

<tr>
<td>Status</td>
<td>{{ $data->status }}</td>
</tr>

<tr>
<td>Tanggal</td>
<td>{{ $data->tanggal_pengajuan }}</td>
</tr>

</table>

<br><br>

<div style="text-align:right">

<p>Sirajaoloan, {{ date('d-m-Y') }}</p>

<br><br><br>

<b>Kepala Desa</b>

</div>

</body>

</html>
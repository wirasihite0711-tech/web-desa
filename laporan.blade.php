<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Desa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f6f9;
        }

        .header{
            background:linear-gradient(135deg,#198754,#20c997);
            color:white;
            padding:40px;
            border-radius:20px;
            margin-top:30px;
            margin-bottom:30px;
            text-align:center;
        }

        .card-laporan{
            border:none;
            border-radius:15px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .card-laporan:hover{
            transform:translateY(-5px);
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <h1 class="fw-bold">Laporan Desa Sirajaoloan</h1>
        <p class="mb-0">
            Informasi laporan administrasi dan kegiatan desa
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card card-laporan">
                <div class="card-body text-center">
                    <h1>👨‍👩‍👧‍👦</h1>
                    <h3>Data Penduduk</h3>
                    <p>Total data penduduk yang tersimpan.</p>
                    <button class="btn btn-primary">
                        Lihat Laporan
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-laporan">
                <div class="card-body text-center">
                    <h1>📄</h1>
                    <h3>Pelayanan Surat</h3>
                    <p>Laporan pelayanan surat desa.</p>
                    <button class="btn btn-success">
                        Lihat Laporan
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-laporan">
                <div class="card-body text-center">
                    <h1>🏛️</h1>
                    <h3>Kegiatan Desa</h3>
                    <p>Laporan kegiatan dan program desa.</p>
                    <button class="btn btn-warning text-dark">
                        Lihat Laporan
                    </button>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow border-0 mt-5">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Ringkasan Laporan</h4>
        </div>

        <div class="card-body">

            <table class="table table-striped table-hover">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Jenis Laporan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Laporan Penduduk</td>
                        <td>15 Juli 2026</td>
                        <td><span class="badge bg-success">Selesai</span></td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Laporan Surat</td>
                        <td>15 Juli 2026</td>
                        <td><span class="badge bg-warning">Proses</span></td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <td>Laporan Kegiatan</td>
                        <td>15 Juli 2026</td>
                        <td><span class="badge bg-primary">Baru</span></td>
                    </tr>
                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>
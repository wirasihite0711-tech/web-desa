<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Desa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background-color:#f4f6f9;
        }

        .hero{
            background: linear-gradient(135deg,#0d6efd,#4f46e5);
            color:white;
            padding:60px 30px;
            border-radius:20px;
            margin-top:30px;
            margin-bottom:30px;
            text-align:center;
        }

        .card-info{
            border:none;
            border-radius:15px;
            box-shadow:0 4px 15px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .card-info:hover{
            transform:translateY(-5px);
        }
    </style>
</head>
<body>

<div class="container">

    <div class="hero">
        <h1 class="fw-bold">Informasi Desa Sirajaoloan</h1>
        <p class="lead">
            Menyediakan informasi terbaru mengenai kegiatan, pembangunan,
            dan pelayanan masyarakat Desa Sirajaoloan.
        </p>
    </div>

    <div class="row">

        <div class="col-md-4 mb-4">
            <div class="card card-info">
                <div class="card-body">
                    <h4>📢 Pengumuman</h4>
                    <p>
                        Informasi penting dan pengumuman resmi dari pemerintah desa.
                    </p>
                    <button class="btn btn-primary">
                        Lihat Detail
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card card-info">
                <div class="card-body">
                    <h4>🏗️ Pembangunan Desa</h4>
                    <p>
                        Informasi perkembangan pembangunan dan infrastruktur desa.
                    </p>
                    <button class="btn btn-success">
                        Lihat Detail
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card card-info">
                <div class="card-body">
                    <h4>🎉 Kegiatan Desa</h4>
                    <p>
                        Jadwal kegiatan sosial, budaya, dan gotong royong masyarakat.
                    </p>
                    <button class="btn btn-warning text-dark">
                        Lihat Detail
                    </button>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow border-0 mt-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Berita Terbaru Desa</h4>
        </div>

        <div class="card-body">
            <h5>Gotong Royong Bersama Warga</h5>
            <p>
                Pemerintah Desa Sirajaoloan mengadakan kegiatan gotong royong
                untuk menjaga kebersihan lingkungan dan meningkatkan kebersamaan warga.
            </p>

            <hr>

            <h5>Pelayanan Administrasi Desa</h5>
            <p>
                Masyarakat dapat mengurus surat keterangan dan administrasi
                desa melalui sistem informasi desa yang telah tersedia.
            </p>
        </div>
    </div>

</div>

</body>
</html>
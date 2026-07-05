<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Desa Sirajaoloan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background-color:#f5f7fa;
        }

        .hero{
            background: linear-gradient(135deg,#0d6efd,#4f46e5);
            color:white;
            padding:60px 20px;
            border-radius:0 0 30px 30px;
            margin-bottom:30px;
        }

        .gallery-card{
            transition:0.3s;
            border:none;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }

        .gallery-card:hover{
            transform:translateY(-8px);
        }

        .gallery-card img{
            height:220px;
            object-fit:cover;
        }
    </style>
</head>
<body>

<div class="hero text-center">
    <h1>📸 Galeri Desa Sirajaoloan</h1>
    <p>Dokumentasi kegiatan dan potensi Desa Sirajaoloan</p>
</div>

<div class="container">

    <div class="row g-4">

        <!-- Kantor Desa -->
        <div class="col-md-4">
            <div class="card gallery-card">
                <img src="{{ asset('images/Kantor Desa.jpg') }}" class="card-img-top" alt="Kantor Desa">
                <div class="card-body text-center">
                    <h5>Kantor Desa</h5>
                    <p class="text-muted">Pusat pelayanan masyarakat desa.</p>
                </div>
            </div>
        </div>

        <!-- Gotong Royong -->
        <div class="col-md-4">
            <div class="card gallery-card">
                <img src="{{ asset('images/Gotong Royong.jpg') }}" class="card-img-top" alt="Gotong Royong">
                <div class="card-body text-center">
                    <h5>Gotong Royong</h5>
                    <p class="text-muted">Kegiatan kebersamaan warga desa.</p>
                </div>
            </div>
        </div>

        <!-- Acara Desa -->
        <div class="col-md-4">
            <div class="card gallery-card">
                <img src="{{ asset('images/acara.jpg') }}" class="card-img-top" alt="Acara Desa">
                <div class="card-body text-center">
                    <h5>Acara Desa</h5>
                    <p class="text-muted">Dokumentasi kegiatan dan acara desa.</p>
                </div>
            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
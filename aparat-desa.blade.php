<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aparat Desa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f6f9;
        }

        .header{
            background:linear-gradient(135deg,#0d6efd,#4f8cff);
            color:white;
            padding:40px;
            border-radius:15px;
            margin-bottom:30px;
        }

        .card-aparat{
            transition:0.3s;
            border:none;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        .card-aparat:hover{
            transform:translateY(-5px);
        }

        .foto{
            width:120px;
            height:120px;
            object-fit:cover;
            border-radius:50%;
            margin:20px auto;
            display:block;
        }
    </style>
</head>
<body>

<div class="container mt-4">

    <div class="header text-center">
        <h1>Aparat Desa Sirajaoloan</h1>
        <p class="mb-0">
            Informasi Struktur Pemerintahan Desa Sirajaoloan
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card card-aparat text-center">
                <img src="https://via.placeholder.com/120"
                     class="foto">

                <div class="card-body">
                    <h4>Kepala Desa</h4>
                    <p class="text-muted">Bapak Nama Kepala Desa</p>
                    <span class="badge bg-primary">
                        Kepala Desa
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-aparat text-center">
                <img src="https://via.placeholder.com/120"
                     class="foto">

                <div class="card-body">
                    <h4>Sekretaris Desa</h4>
                    <p class="text-muted">Bapak/Ibu Nama Sekdes</p>
                    <span class="badge bg-success">
                        Sekretaris Desa
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-aparat text-center">
                <img src="https://via.placeholder.com/120"
                     class="foto">

                <div class="card-body">
                    <h4>Kaur Keuangan</h4>
                    <p class="text-muted">Bapak/Ibu Nama Kaur</p>
                    <span class="badge bg-warning text-dark">
                        Kaur Keuangan
                    </span>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>
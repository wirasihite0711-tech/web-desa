<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Informasi Administrasi Desa Sirajaoloan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success">

    <div class="container-fluid">

        <a class="navbar-brand" href="/dashboard">

            <i class="fa-solid fa-building"></i>

            Desa Sirajaoloan

        </a>

        <div class="ms-auto">

            <a href="/logout" class="btn btn-danger">

                Logout

            </a>

        </div>

    </div>

</nav>

<div class="container-fluid">

<div class="row">

<div class="col-md-2 bg-light vh-100">

<br>

<a href="/dashboard" class="btn btn-success w-100 mb-2">

Dashboard

</a>

<a href="/penduduk" class="btn btn-primary w-100 mb-2">

Data Penduduk

</a>

<a href="/pelayanan-surat" class="btn btn-warning w-100 mb-2">

Pelayanan Surat

</a>

<a href="#" class="btn btn-info w-100 mb-2">

Laporan

</a>

</div>

<div class="col-md-10 mt-3">

@yield('content')

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Desa Sirajaoloan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:linear-gradient(135deg,#eef2ff,#f8fafc);
    font-family:'Segoe UI',sans-serif;
}

/* SIDEBAR */
.sidebar{
    position:fixed;
    top:0;
    left:0;
    width:270px;
    height:100vh;
    background:linear-gradient(180deg,#1e3a8a,#312e81,#581c87);
    box-shadow:4px 0 20px rgba(0,0,0,0.15);
    overflow-y: auto;
}

.sidebar h3{
    color:white;
    text-align:center;
    padding:25px;
    font-weight:bold;
    border-bottom:1px solid rgba(255,255,255,.2);
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:14px 20px;
    margin:8px 12px;
    border-radius:12px;
    transition:.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,.15);
    transform:translateX(5px);
}

/* CONTENT */
.content{
    margin-left:270px;
    padding:35px;
}

.content h2{
    font-size:42px;
    font-weight:700;
    color:#1e293b;
}

.content p{
    color:#64748b;
    font-size:16px;
}

/* CARD */
.card-box{
    border:none;
    border-radius:20px;
    color:white;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,.15);
    transition:.3s;
}

.card-box:hover{
    transform:translateY(-5px);
}

.bg1{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
}

.bg2{
    background:linear-gradient(135deg,#22c55e,#16a34a);
}

.bg3{
    background:linear-gradient(135deg,#ef4444,#dc2626);
}

.bg4{
    background:linear-gradient(135deg,#f59e0b,#d97706);
}

.card-body h5{
    font-size:18px;
    margin-bottom:10px;
}

.card-body h2{
    color:white;
    font-size:42px;
}

/* HEADER */
.header-box{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
    margin-bottom:25px;
}

</style>

</head>
<body>

<!-- Sidebar -->
<div class="sidebar">

    <h3>🏛 Desa Sirajaoloan</h3>

    <a href="/dashboard">🏠 Dashboard</a>
    <a href="/galeri-desa">🖼️ Galeri Desa</a>
    <a href="/penduduk">👥 Data Penduduk</a>
    <a href="/pelayanan-surat">📄 Pelayanan Surat</a>
    <a href="/pengajuan-surat">📋 Pengajuan Surat</a>
    <a href="/aparat-desa">👤 Aparat Desa</a>
    <a href="/informasi-desa">📢 Informasi Desa</a>
    <a href="/laporan">📑 Laporan</a>
    <a href="/logout">🚪 Logout</a>

</div>

<!-- Content -->
<div class="content">

    <div class="header-box">
        <h2>Dashboard Admin</h2>
        <p>
            Selamat Datang di Sistem Informasi Pelayanan Masyarakat Desa Sirajaoloan
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-3">
            <div class="card card-box bg1">
                <div class="card-body">
                    <h5>Total Penduduk</h5>
                    <h2>1250</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-box bg2">
                <div class="card-body">
                    <h5>Pengajuan Surat</h5>
                    <h2>85</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-box bg3">
                <div class="card-body">
                    <h5>Surat Selesai</h5>
                    <h2>70</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-box bg4">
                <div class="card-body">
                    <h5>Aparat Desa</h5>
                    <h2>10</h2>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>
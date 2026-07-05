<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin Desa Sirajaoloan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:flex-end;
            align-items:center;
            padding-right:120px;

            background:url('/images/sirajaoloan.jpg');
            background-size:cover;
            background-position:center;
            background-repeat:no-repeat;
        }

        .login-card{
            width:450px;
            background:rgba(255,255,255,0.92);
            backdrop-filter:blur(3px);
            padding:40px;
            border-radius:25px;
            box-shadow:0 10px 30px rgba(0,0,0,.2);
        }

        h1{
            text-align:center;
            font-weight:bold;
            margin-bottom:10px;
        }

        p{
            text-align:center;
            color:#666;
            margin-bottom:30px;
        }

        .btn-login{
            width:100%;
            height:50px;
            border:none;
            border-radius:10px;
            background:#0d6efd;
            color:white;
            font-size:18px;
            font-weight:bold;
        }
    </style>
</head>
<body>

<div class="login-card">

    <h1>Selamat Datang</h1>

    <p>Sistem Informasi Desa Sirajaoloan</p>

    <form action="/login" method="POST">

        @csrf

        <div class="mb-3">
            <label>Username</label>
            <input type="text"
                   name="username"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password"
                   name="password"
                   class="form-control"
                   required>
        </div>

        <button type="submit" class="btn-login">
            Login
        </button>

    </form>

</div>

</body>
</html>
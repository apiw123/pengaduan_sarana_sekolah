<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Siswa</title>

    <style>
        body{
            margin:0;
            font-family: 'Segoe UI', sans-serif;
            background:#f4f8fb;
        }

        /* NAVBAR */
        .navbar{
            background:#0d6efd;
            color:white;
            padding:15px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .navbar h2{
            margin:0;
        }

        .logout{
            background:red;
            color:white;
            padding:8px 15px;
            text-decoration:none;
            border-radius:5px;
        }

        /* CONTAINER */
        .container{
            padding:30px;
        }

        /* CARD */
        .card-container{
            display:flex;
            gap:20px;
        }

        .card{
            flex:1;
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-5px);
        }

        .card h3{
            margin-bottom:10px;
            color:#0d6efd;
        }

        .card p{
            color:#555;
        }

        .btn{
            display:inline-block;
            margin-top:15px;
            padding:10px 15px;
            background:#0d6efd;
            color:white;
            text-decoration:none;
            border-radius:5px;
        }

        .btn:hover{
            background:#084298;
        }

        /* HEADER TEXT */
        .welcome{
            margin-bottom:25px;
        }

        .welcome h1{
            margin:0;
            color:#333;
        }

        .welcome p{
            color:#666;
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <h2>Pengaduan Sarana Sekolah</h2>
        <a href="/logout" class="logout">Logout</a>
    </div>

    <!-- CONTENT -->
    <div class="container">

        <div class="welcome">
            <h1>Dashboard Siswa</h1>
            <p>Selamat datang! Silakan kirim aspirasi atau cek histori pengaduan kamu.</p>
        </div>

        <div class="card-container">

            <!-- CARD KIRIM -->
            <div class="card">
                <h3>Kirim Aspirasi</h3>
                <p>Laporkan kerusakan atau masalah sarana sekolah dengan mudah.</p>
                <a href="/kirim" class="btn">Kirim Sekarang</a>
            </div>

            <!-- CARD HISTORI -->
            <div class="card">
                <h3>Histori Aspirasi</h3>
                <p>Lihat semua laporan yang sudah kamu kirim beserta statusnya.</p>
                <a href="/histori" class="btn">Lihat Histori</a>
            </div>

        </div>

    </div>

</body>
</html>
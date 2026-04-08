<!DOCTYPE html>
<html>
<head>
    <title>Kirim Aspirasi</title>

    <style>
        body{
            margin:0;
            font-family:'Segoe UI', sans-serif;
            background:#f1f7ff;
        }

        /* NAVBAR */
        .navbar{
            background:#0066cc; /* biru BCA */
            color:white;
            padding:15px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .navbar h2{
            margin:0;
        }

        .back{
            color:white;
            text-decoration:none;
            background:rgba(255,255,255,0.2);
            padding:8px 15px;
            border-radius:5px;
        }

        /* CONTAINER */
        .container{
            display:flex;
            justify-content:center;
            align-items:center;
            height:90vh;
        }

        /* CARD */
        .card{
            background:white;
            padding:30px;
            width:400px;
            border-radius:12px;
            box-shadow:0 5px 20px rgba(0,0,0,0.1);
        }

        .card h2{
            text-align:center;
            color:#0066cc;
            margin-bottom:20px;
        }

        /* INPUT */
        select, textarea{
            width:100%;
            padding:10px;
            border:1px solid #ccc;
            border-radius:6px;
            outline:none;
            margin-top:5px;
        }

        select:focus, textarea:focus{
            border-color:#0066cc;
        }

        textarea{
            height:120px;
            resize:none;
        }

        label{
            font-size:14px;
            color:#333;
        }

        /* BUTTON */
        .btn{
            width:100%;
            padding:12px;
            background:#0066cc;
            color:white;
            border:none;
            border-radius:6px;
            margin-top:20px;
            cursor:pointer;
            font-size:16px;
        }

        .btn:hover{
            background:#004a99;
        }

        /* SUCCESS */
        .alert{
            background:#d1e7dd;
            color:#0f5132;
            padding:10px;
            border-radius:6px;
            margin-bottom:15px;
            text-align:center;
        }

    </style>
</head>
<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <h2>Pengaduan Sarana</h2>
        <a href="/" class="back">Kembali</a>
    </div>

    <div class="container">
        <div class="card">

            <h2>Kirim Aspirasi</h2>

            @if(session('success'))
                <div class="alert">
                    {{ session('success') }}
                </div>
            @endif

            <form action="/kirim" method="POST">
                @csrf

                <label>Kategori</label>
                <select name="kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategori as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>

                <br><br>

                <label>Isi Aspirasi</label>
                <textarea name="isi" placeholder="Tulis aspirasi kamu..." required></textarea>

                <button type="submit" class="btn">Kirim Aspirasi</button>
            </form>

        </div>
    </div>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Aspirasi</title>

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f9ff;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 700px;
            margin: auto;
        }

        h2 {
            color: #0d47a1;
            text-align: center;
            margin-bottom: 20px;
        }

        .card {
            background: #ffffff;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.08);
            border-left: 6px solid #1976d2;
        }

        .label {
            font-weight: 600;
            color: #0d47a1;
        }

        .status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 10px;
            background-color: #e3f2fd;
            color: #1565c0;
            font-size: 13px;
            margin-left: 5px;
        }

        .section {
            margin-top: 20px;
        }

        .feedback-box {
            background: #f1f7ff;
            padding: 12px;
            border-radius: 10px;
            margin-top: 10px;
        }

        .feedback-item {
            margin: 6px 0;
            color: #333;
        }

        .empty {
            color: #999;
            font-style: italic;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background-color: #1976d2;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: #0d47a1;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>📄 Detail Aspirasi</h2>

    <div class="card">

        <p><span class="label">Isi:</span> {{ $data->isi }}</p>

        <p>
            <span class="label">Kategori:</span> 
            {{ $data->kategori->nama_kategori ?? '-' }}
        </p>

        <p>
            <span class="label">Status:</span> 
            <span class="status">{{ $data->status }}</span>
        </p>

        <div class="section">
            <p class="label">💬 Feedback</p>

            <div class="feedback-box">
                @forelse($data->feedback as $fb)
                    <p class="feedback-item">- {{ $fb->isi_feedback }}</p>
                @empty
                    <p class="empty">Belum ada feedback</p>
                @endforelse
            </div>
        </div>

        <a href="/admin" class="btn">← Kembali</a>

    </div>

</div>

</body>
</html>
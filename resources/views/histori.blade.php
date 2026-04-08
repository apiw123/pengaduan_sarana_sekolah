<!DOCTYPE html>
<html>
<head>
    <title>Histori Aspirasi</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f9ff;
            margin: 0;
            padding: 20px;
        }

        h2 {
            color: #0d47a1;
            text-align: center;
            margin-bottom: 30px;
        }

        .card {
            background: #ffffff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: 0.3s;
            border-left: 6px solid #1976d2;
        }

        .card:hover {
            transform: translateY(-3px);
        }

        .label {
            font-weight: 600;
            color: #0d47a1;
        }

        .status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 500;
            background-color: #e3f2fd;
            color: #1565c0;
        }

        .feedback-box {
            margin-top: 10px;
            padding: 10px;
            background-color: #f1f7ff;
            border-radius: 8px;
        }

        .feedback-item {
            margin: 5px 0;
            color: #333;
        }

        .empty {
            color: #999;
            font-style: italic;
        }
    </style>
</head>
<body>

<h2>📋 Histori Aspirasi</h2>

@foreach($aspirasi as $item)
    <div class="card">
        <p><span class="label">Isi:</span> {{ $item->isi }}</p>

        <p>
            <span class="label">Status:</span> 
            <span class="status">{{ $item->status }}</span>
        </p>

        <div class="feedback-box">
            <p class="label">💬 Feedback:</p>

            @forelse($item->feedback as $fb)
                <p class="feedback-item">- {{ $fb->isi_feedback }}</p>
            @empty
                <p class="empty">Belum ada feedback</p>
            @endforelse
        </div>
    </div>
@endforeach

</body>
</html>
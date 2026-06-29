<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Arsip Cerita</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; color: #222; margin: 24px; }
        h1 { font-size: 20px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 18px; }
        th, td { border: 1px solid #444; padding: 8px; vertical-align: top; }
        th { background: #f4f4f4; }
        .small { font-size: 12px; color: #555; }
        .synopsis { white-space: pre-wrap; }
    </style>
</head>
<body>
    <header>
        <h1>Arsip Cerita</h1>
        <p class="small">Dibuat pada {{ now()->format('d M Y H:i') }}</p>
    </header>

    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Tahun</th>
                <th>Ringkasan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stories as $story)
                <tr>
                    <td>{{ $story->title }}</td>
                    <td>{{ $story->category }}</td>
                    <td>{{ $story->year }}</td>
                    <td class="synopsis">{{ $story->synopsis }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

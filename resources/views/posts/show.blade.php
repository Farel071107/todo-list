<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lihat Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h3>Detail Data</h3>
    <div class="card p-3">
        <h5>{{ $post->title }}</h5>
        <p>{{ $post->content }}</p>
    </div>
    <a href="{{ route('posts.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bisa tambahkan CSS/Bootstrap sesuai kebutuhan -->
</head>
<body>
    <div style="max-width:900px;margin:40px auto;padding:20px;">
        <h1>Selamat Datang</h1>
        <p>Silakan login atau registrasi untuk melihat posts.</p>

        <a href="{{ route('login') }}">Login</a>
        <span> | </span>
        <a href="{{ route('register') }}">Register</a>
    </div>
</body>
</html>

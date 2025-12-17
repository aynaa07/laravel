<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    @include('components.navbar', ['title' => 'Dashboard'])

    <div style="max-width:900px;margin:40px auto;padding:40px;background:white;border-radius:15px;text-align:center;box-shadow:0 6px 18px rgba(90,77,224,0.2);">
        <h2>Selamat Datang 🎉</h2>
        <p style="font-size:18px;">Halo, <strong>{{ auth()->user()->name }}</strong>!</p>

        <a href="{{ route('products.index') }}" style="padding:12px 25px;border-radius:10px;background:linear-gradient(90deg,#3a7bd5,#5a4de0);color:white;text-decoration:none;font-weight:bold;">Kelola Produk</a>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register</title>
<style>
body { background:#f3f0fa; font-family:Arial,sans-serif; display:flex; justify-content:center; align-items:center; height:100vh; }
.container { background:white; padding:30px; border-radius:12px; box-shadow:0 6px 18px rgba(90,77,224,0.15); width:350px; }
h2 { text-align:center; margin-bottom:20px; color:#5a4de0; }
input { width:100%; padding:10px; margin:8px 0; border-radius:8px; border:1px solid #cfcfcf; }
button { width:100%; padding:12px; background:linear-gradient(90deg,#3a7bd5,#5a4de0); color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; }
button:hover { background:linear-gradient(90deg,#5a4de0,#3a7bd5); }
a { display:block; text-align:center; margin-top:15px; text-decoration:none; color:#5a4de0; }
a:hover { text-decoration:underline; }
</style>
</head>
<body>
<div class="container">
    <h2>📝 Register</h2>

    @if($errors->any())
        <div style="color:red;margin-bottom:10px;">
            @foreach($errors->all() as $err) <div>{{ $err }}</div> @endforeach
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Nama Lengkap" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
        <button type="submit">Daftar</button>
    </form>
    <a href="{{ route('login') }}">Sudah punya akun? Login</a>
</div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Produk</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-dark@5/dark.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body { background:#f3f0fa; font-family:Arial,sans-serif; margin:0; padding:0; }
.container { width:90%; max-width:1000px; margin:40px auto; background:white; padding:30px; border-radius:12px; box-shadow:0 6px 18px rgba(90,77,224,0.15); }
h2 { text-align:center; margin-bottom:25px; color:#5a4de0; }
.btn-add { background:linear-gradient(90deg,#3a7bd5,#5a4de0); color:white; padding:10px 15px; text-decoration:none; border-radius:8px; font-weight:bold; transition:0.3s; }
.btn-add:hover { background:linear-gradient(90deg,#5a4de0,#3a7bd5); }
table { width:100%; border-collapse:collapse; margin-top:15px; }
table th { background:#e0d9f5; color:#3a3a3a; }
table, th, td { border:1px solid #d1d1d1; }
th, td { text-align:center; padding:10px; }
.btn-edit { background:#8a2be2; padding:6px 12px; text-decoration:none; color:white; border-radius:5px; font-weight:bold; transition:0.3s; }
.btn-edit:hover { background:#5a1ebc; }
.btn-delete { background:#dc3545; padding:6px 12px; border:none; color:white; border-radius:5px; cursor:pointer; font-weight:bold; transition:0.3s; }
.btn-delete:hover { background:#b52a36; }
.stock-low { background:#ffb3b3; font-weight:bold; color:#800000; border-radius:5px; padding:4px 8px; }
.stock-ok { background:#b3ffb3; font-weight:bold; color:#006600; border-radius:5px; padding:4px 8px; }
</style>
</head>
<body>
@include('components.navbar', ['title'=>'Daftar Produk'])

<div class="container">
<h2>📦 Daftar Produk</h2>
<a href="{{ route('products.create') }}" class="btn-add">+ Tambah Produk</a>

<table>
<tr>
<th>ID</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Toko</th><th>Deskripsi</th><th>Aksi</th>
</tr>

@foreach($products as $p)
<tr>
<td>{{ $p->id }}</td>
<td>{{ $p->name }}</td>
<td>Rp {{ number_format($p->price,0,',','.') }}</td>
<td><span class="{{ $p->stock < 5 ? 'stock-low':'stock-ok' }}">{{ $p->stock }}</span></td>
<td>{{ $p->store }}</td>
<td>{{ $p->description }}</td>
<td>
<a href="{{ route('products.edit',$p->id) }}" class="btn-edit">Edit</a>
<form id="delete-form-{{ $p->id }}" action="{{ route('products.destroy',$p->id) }}" method="POST" style="display:inline;">
@csrf @method('DELETE')
</form>
<button type="button" class="btn-delete" onclick="confirmDelete({{ $p->id }})">Hapus</button>
</td>
</tr>
@endforeach
</table>
</div>

<script>
function confirmDelete(id){
const messages = ["Yakin mau hapus produk ini? 😱","Hati-hati! Produk akan hilang! 😵","Ups! Ini serius ingin dihapus? 😬","Are you sure? 😎"];
const randomMsg = messages[Math.floor(Math.random()*messages.length)];
Swal.fire({title:'Hapus Produk',text:randomMsg,icon:'warning',showCancelButton:true,confirmButtonColor:'#dc3545',cancelButtonColor:'#3085d6',confirmButtonText:'Ya, hapus!',cancelButtonText:'Batal',reverseButtons:true}).then((result)=>{if(result.isConfirmed){document.getElementById('delete-form-'+id).submit();}});
}
</script>
</body>
</html>

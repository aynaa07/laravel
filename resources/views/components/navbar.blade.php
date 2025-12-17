<div class="navbar">
    <div><strong>{{ $title ?? 'Dashboard' }}</strong></div>
    <div>
        <a href="{{ route('dashboard') }}">Home</a>
        <a href="{{ route('products.index') }}">Produk</a>
        
        <!-- Logout via POST -->
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit"
                    style="background:none;border:none;color:white;cursor:pointer;font-weight:bold;font-size:16px;">
                Logout
            </button>
        </form>
    </div>
</div>

<style>
.navbar {
    background: linear-gradient(90deg,#5a4de0,#3a7bd5);
    color:white;
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.navbar a, .navbar form button {
    margin-left:20px;
    text-decoration:none;
    color:white;
    font-weight:bold;
}
.navbar a:hover, .navbar form button:hover { text-decoration:underline; }
</style>

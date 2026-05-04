<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - DS SUSPENSION</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; background-color: #f4f7f6; color: #333; display: flex; height: 100vh; }
        .sidebar { width: 250px; background-color: #2c3e50; color: white; padding: 20px; display: flex; flex-direction: column; }
        .sidebar h2 { text-align: center; border-bottom: 1px solid #34495e; padding-bottom: 15px; margin-bottom: 20px; }
        .menu-item { padding: 12px; margin-bottom: 8px; background-color: #34495e; color: white; text-decoration: none; border-radius: 5px; transition: 0.3s; }
        .menu-item:hover { background-color: #1abc9c; }
        .content { flex-grow: 1; padding: 30px; overflow-y: auto; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .btn-logout { margin-top: auto; padding: 10px; background: #e74c3c; color: white; border: none; border-radius: 5px; cursor: pointer; text-align: center; }
    </style>
</head>
<body>

    <!-- Sidebar Admin -->
    <div class="sidebar">
        <h2>DS ADMIN</h2>
        <a href="#" class="menu-item">Beranda</a>
        <a href="#" class="menu-item"> Kelola Customer</a>
        <a href="#" class="menu-item"> Kelola Mekanik</a>
        <a href="#" class="menu-item"> Antrean FCFS</a>
        <a href="#" class="menu-item"> Validasi DP</a>
        
        <form action="{{ route('logout') }}" method="POST" style="margin-top: auto; display: flex; flex-direction: column;">
            @csrf
            <button type="submit" class="btn-logout">Keluar (Logout)</button>
        </form>
    </div>

    <!-- Area Konten Utama -->
    <div class="content">
        <h1>Halo, {{ Auth::user()->name }}!</h1>
        
        <div class="card">
            <h3>Pusat Kontrol Administrasi</h3>
            <p>Di sinilah Anda dapat memantau pendaftaran customer baru, memvalidasi bukti transfer Down Payment (DP), dan memastikan antrean berjalan sesuai algoritma First Come First Serve (FCFS).</p>
        </div>
        
        <div class="card" style="border-left: 5px solid #1abc9c;">
            <h4>Info Singkat:</h4>
            <p>Sistem ini membatasi kapasitas maksimal 5 kendaraan per mekanik setiap harinya. Pastikan untuk selalu memeriksa validitas DP sebelum mengonfirmasi nomor antrean.</p>
        </div>
    </div>

</body>
</html>
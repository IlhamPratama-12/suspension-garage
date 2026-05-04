<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Pemilik - DS SUSPENSION</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; background-color: #f4f7f6; color: #333; display: flex; height: 100vh; }
        .sidebar { width: 250px; background-color: #1a252f; color: white; padding: 20px; display: flex; flex-direction: column; }
        .sidebar h2 { text-align: center; color: #f1c40f; border-bottom: 1px solid #2c3e50; padding-bottom: 15px; margin-bottom: 20px; }
        .menu-item { padding: 12px; margin-bottom: 8px; background-color: #2c3e50; color: white; text-decoration: none; border-radius: 5px; transition: 0.3s; }
        .menu-item:hover { background-color: #f1c40f; color: #1a252f; font-weight: bold; }
        .content { flex-grow: 1; padding: 30px; overflow-y: auto; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .btn-logout { margin-top: auto; padding: 10px; background: #e74c3c; color: white; border: none; border-radius: 5px; cursor: pointer; text-align: center; }
    </style>
</head>
<body>

    <!-- Sidebar Pemilik -->
    <div class="sidebar">
        <h2>DS OWNER</h2>
        <a href="#" class="menu-item"> Ringkasan Kinerja</a>
        <a href="#" class="menu-item"> Laporan Keuangan</a>
        <a href="#" class="menu-item"> Data Booking</a>
        <a href="#" class="menu-item"> Data Customer</a>
        
        <form action="{{ route('logout') }}" method="POST" style="margin-top: auto; display: flex; flex-direction: column;">
            @csrf
            <button type="submit" class="btn-logout">Keluar (Logout)</button>
        </form>
    </div>

    <!-- Area Konten Utama -->
    <div class="content">
        <h1>Selamat Datang, {{ Auth::user()->name }}</h1>
        
        <div class="card">
            <h3>Panel Eksekutif DS SUSPENSION</h3>
            <p>Halaman ini dirancang khusus untuk memantau ringkasan operasional harian bengkel. Anda dapat melihat laporan transaksi, jumlah antrean aktif, serta tingkat efisiensi para mekanik.</p>
        </div>
    </div>

</body>
</html>
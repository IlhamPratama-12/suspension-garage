<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Mekanik - DS SUSPENSION</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; background-color: #f4f7f6; color: #333; display: flex; height: 100vh; }
        .sidebar { width: 250px; background-color: #7f8c8d; color: white; padding: 20px; display: flex; flex-direction: column; }
        .sidebar h2 { text-align: center; border-bottom: 1px solid #95a5a6; padding-bottom: 15px; margin-bottom: 20px; }
        .menu-item { padding: 12px; margin-bottom: 8px; background-color: #95a5a6; color: white; text-decoration: none; border-radius: 5px; transition: 0.3s; }
        .menu-item:hover { background-color: #e67e22; }
        .content { flex-grow: 1; padding: 30px; overflow-y: auto; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .btn-logout { margin-top: auto; padding: 10px; background: #c0392b; color: white; border: none; border-radius: 5px; cursor: pointer; text-align: center; }
    </style>
</head>
<body>

    <!-- Sidebar Mekanik -->
    <div class="sidebar">
        <h2>WORKSHOP</h2>
        <a href="#" class="menu-item"> Antrean Hari Ini</a>
        <a href="#" class="menu-item"> Update Status Servis</a>
        <a href="#" class="menu-item"> Riwayat Pekerjaan</a>
        
        <form action="{{ route('logout') }}" method="POST" style="margin-top: auto; display: flex; flex-direction: column;">
            @csrf
            <button type="submit" class="btn-logout">Selesai Bekerja (Logout)</button>
        </form>
    </div>

    <!-- Area Konten Utama -->
    <div class="content">
        <h1>Semangat Bekerja, {{ Auth::user()->name }}! 🔧</h1>
        
        <div class="card">
            <h3>Daftar Tugas (Maksimal 5 Kendaraan/Hari)</h3>
            <p>Silakan kerjakan kendaraan pelanggan sesuai dengan urutan nomor antrean yang tertera. Jangan lupa untuk memperbarui status (Proses -> Selesai) agar pelanggan dapat mengetahuinya secara real-time.</p>
        </div>
    </div>

</body>
</html>
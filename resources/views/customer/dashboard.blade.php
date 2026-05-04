<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Customer - DS SUSPENSION</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; background-color: #f4f7f6; color: #333; display: flex; height: 100vh; }
        .sidebar { width: 250px; background-color: #3498db; color: white; padding: 20px; display: flex; flex-direction: column; }
        .sidebar h2 { text-align: center; border-bottom: 1px solid #2980b9; padding-bottom: 15px; margin-bottom: 20px; }
        .menu-item { padding: 12px; margin-bottom: 8px; background-color: #2980b9; color: white; text-decoration: none; border-radius: 5px; transition: 0.3s; }
        .menu-item:hover { background-color: #ecf0f1; color: #2980b9; font-weight: bold; }
        .content { flex-grow: 1; padding: 30px; overflow-y: auto; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .btn-action { padding: 12px 20px; background-color: #e67e22; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; text-decoration: none; display: inline-block; }
        .btn-logout { margin-top: auto; padding: 10px; background: #c0392b; color: white; border: none; border-radius: 5px; cursor: pointer; text-align: center; }
    </style>
</head>
<body>

    <!-- Sidebar Customer -->
    <div class="sidebar">
        <h2>PELANGGAN</h2>
        <a href="{{ route('customer.booking.buat') }}" class="menu-item"> Buat Booking Baru</a>
        <a href="#" class="menu-item"> Cek Nomor Antrean</a>
        <a href="{{ route('customer.riwayat') }}" class="menu-item"> Riwayat Servis</a>
        
        <form action="{{ route('logout') }}" method="POST" style="margin-top: auto; display: flex; flex-direction: column;">
            @csrf
            <button type="submit" class="btn-logout">Keluar (Logout)</button>
        </form>
    </div>

    <!-- Area Konten Utama -->
    <div class="content">
        <h1>Halo, {{ Auth::user()->name }}!</h1>
        
        <div class="card" style="text-align: center; padding: 40px;">
            <h3>Shockbreaker Motor Anda Bermasalah?</h3>
            <p style="margin-bottom: 25px; color: #7f8c8d;">Booking layanan Rebound sekarang. Pilih mekanik andalan Anda dan amankan posisi antrean Anda hari ini.</p>
            <a href="{{ route('customer.booking.buat') }}" class="btn-action">Buat Booking Sekarang</a>
        </div>
        
        <div class="card">
            <h4>Informasi Penting:</h4>
            <p>Sistem antrean kami menggunakan metode <strong>First Come First Serve</strong>. Nomor urut Anda akan secara otomatis terbit setelah Anda mengunggah bukti pembayaran Down Payment (DP) dan divalidasi oleh Admin bengkel.</p>
        </div>
    </div>

</body>
</html>
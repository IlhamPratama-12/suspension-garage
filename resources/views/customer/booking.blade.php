<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Booking - DS SUSPENSION</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; padding: 30px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .section-title { border-bottom: 2px solid #2980b9; padding-bottom: 5px; margin-top: 30px; margin-bottom: 15px; color: #2980b9; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #333; font-size: 14px; }
        input[type="text"], input[type="date"], select, input[type="file"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .readonly-input { background-color: #e9ecef; cursor: not-allowed; }
        .btn-submit { width: 100%; padding: 12px; background-color: #e67e22; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; font-weight: bold; margin-top: 20px;}
        .btn-submit:hover { background-color: #d35400; }
        .btn-back { display: inline-block; margin-bottom: 20px; color: #2980b9; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <div class="container">
        <a href="{{ route('dashboard') }}" class="btn-back">⬅ Kembali ke Dashboard</a>
        <h2 style="margin-top:0;">Form Pendaftaran Servis Baru</h2>
        
        @if(session('error'))
            <p style="color: red; font-weight: bold; padding: 10px; background: #fadbd8; border-radius: 5px;">{{ session('error') }}</p>
        @endif

        <form action="{{ route('customer.booking.simpan') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- BAGIAN 1: DATA DIRI & KENDARAAN -->
            <h4 class="section-title">1. Data Diri & Kendaraan</h4>
            
            <div class="form-group">
                <label>Nama Customer:</label>
                <!-- Nama otomatis terisi dan tidak bisa diedit (readonly) -->
                <input type="text" value="{{ Auth::user()->name }}" class="readonly-input" readonly>
            </div>

            <div class="form-group">
                <label>Nomor Telepon / WhatsApp:</label>
                <input type="text" name="no_telp" placeholder="Contoh: 081234567890" required>
            </div>

            <div style="display: flex; gap: 15px;">
                <div class="form-group" style="flex: 1;">
                    <label>Nomor Plat Motor:</label>
                    <input type="text" name="no_plat" placeholder="Contoh: L 1234 AB" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Warna Motor:</label>
                    <input type="text" name="warna_motor" placeholder="Contoh: Hitam" required>
                </div>
            </div>

            <div class="form-group">
                <label>Tipe Motor:</label>
                <input type="text" name="tipe_motor" placeholder="Contoh: Honda Vario 150" required>
            </div>

            <!-- BAGIAN 2: DETAIL LAYANAN -->
            <h4 class="section-title">2. Detail Layanan Servis</h4>

            <div class="form-group">
                <label>Pilih Layanan Servis:</label>
                <select name="layanan_id" required>
                    <option value="">-- Pilih Layanan --</option>
                    @foreach($layanans as $layanan)
                        <option value="{{ $layanan->id }}">{{ $layanan->nama_layanan }} (Rp {{ number_format($layanan->harga, 0, ',', '.') }})</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Pilih Mekanik Andalan Anda:</label>
                <select name="mekanik_id" required>
                    <option value="">-- Pilih Mekanik --</option>
                    @foreach($mekaniks as $mekanik)
                        <option value="{{ $mekanik->id }}">{{ $mekanik->name }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display: flex; gap: 15px;">
                <div class="form-group" style="flex: 1;">
                    <label>Tanggal Rencana Kedatangan:</label>
                    <input type="date" name="tanggal_booking" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Waktu Kedatangan:</label>
                    <select name="waktu_kedatangan" required>
                        <option value="">-- Pilih Jam --</option>
                        <option value="08:00">08:00 WIB</option>
                        <option value="09:00">09:00 WIB</option>
                        <option value="10:00">10:00 WIB</option>
                        <option value="11:00">11:00 WIB</option>
                        <option value="13:00">13:00 WIB</option>
                        <option value="14:00">14:00 WIB</option>
                        <option value="15:00">15:00 WIB (Close Order)</option>
                    </select>
                </div>
            </div>

            <!-- BAGIAN 3: PEMBAYARAN DP -->
            <h4 class="section-title">3. Verifikasi Pembayaran DP</h4>
            
            <div style="background-color: #e8f8f5; padding: 15px; border-left: 5px solid #1abc9c; margin-bottom: 20px; border-radius: 4px;">
                <h4 style="margin-top: 0; color: #16a085;">Instruksi Down Payment (DP)</h4>
                <p style="margin: 5px 0; font-size: 14px;">Transfer DP sebesar <strong>Rp 50.000</strong> ke rekening pemilik bengkel berikut untuk mengamankan antrean Anda:</p>
                <h3 style="margin: 10px 0; color: #2c3e50;">BCA: 1234567890 a/n Pemilik DS</h3>
            </div>

            <div class="form-group">
                <label>Upload Bukti Pembayaran DP (JPG/PNG/PDF):</label>
                <input type="file" name="bukti_dp" accept=".jpg,.jpeg,.png,.pdf" required style="background: #fff;">
            </div>

            <button type="submit" class="btn-submit">Selesaikan Booking & Dapatkan Nomor Antrean</button>
        </form>
    </div>

</body>
</html>
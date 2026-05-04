<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat & Antrean - DS SUSPENSION</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; padding: 30px; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #2980b9; color: white; }
        .status-badge { padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold; color: white; }
        .bg-warning { background-color: #f39c12; }
        .bg-success { background-color: #2ecc71; }
        .btn-back { display: inline-block; margin-bottom: 20px; color: #2980b9; text-decoration: none; }
    </style>
</head>
<body>

    <div class="container">
        <a href="{{ route('dashboard') }}" class="btn-back">⬅ Kembali ke Dashboard</a>
        <h2>Riwayat Booking & Status Antrean Anda</h2>

        @if(session('success'))
            <p style="color: green; font-weight: bold; padding: 10px; background: #e8f8f5; border-radius: 5px;">{{ session('success') }}</p>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Tanggal Booking</th>
                    <th>Nomor Antrean FCFS</th>
                    <th>Status Pembayaran DP</th>
                    <th>Progres Servis</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td>{{ $booking->tanggal_booking }}</td>
                        <td>
                            @if($booking->nomor_antrean)
                                <strong style="font-size: 18px; color: #e67e22;">#{{ $booking->nomor_antrean }}</strong>
                            @else
                                <span style="color: #95a5a6; font-style: italic;">Menunggu DP...</span>
                            @endif
                        </td>
                        <td>
                            @if($booking->status_pembayaran == 'Menunggu Verifikasi')
                                <span class="status-badge bg-warning">{{ $booking->status_pembayaran }}</span>
                            @else
                                <span class="status-badge bg-success">{{ $booking->status_pembayaran }}</span>
                            @endif
                        </td>
                        <td>{{ $booking->status_servis }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #7f8c8d;">Belum ada riwayat booking. Ayo buat pesanan pertamamu!</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>
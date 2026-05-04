<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Layanan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // READ: Menampilkan daftar booking milik customer tersebut
    public function indexCustomer()
    {
        // Mengambil data booking khusus untuk customer yang sedang login
        $bookings = Booking::where('customer_id', Auth::id())->get();
        return view('customer.riwayat_booking', compact('bookings'));
    }

    // Menampilkan halaman Form Create Booking
    public function create()
    {
        $layanans = Layanan::all(); // Ambil semua data layanan
        $mekaniks = User::where('role', 'Mekanik')->get(); // Ambil semua mekanik
        return view('customer.booking', compact('layanans', 'mekaniks'));
    }

    // CREATE: Menyimpan data booking ke database
    public function store(Request $request)
 {
     $request->validate([
         'no_telp' => 'required',
         'no_plat' => 'required',
         'tipe_motor' => 'required',
         'warna_motor' => 'required',
         'layanan_id' => 'required',
         'mekanik_id' => 'required',
         'tanggal_booking' => 'required|date',
         'waktu_kedatangan' => 'required',
         'bukti_dp' => 'required|mimes:jpg,jpeg,png,pdf|max:2048',
     ]);

     // 1. CEK KUOTA (Maksimal 5)
     $jumlahBookingHariIni = Booking::where('mekanik_id', $request->mekanik_id)
                                  ->where('tanggal_booking', $request->tanggal_booking)
                                  ->count();
     if ($jumlahBookingHariIni >= 5) {
         return back()->with('error', 'Maaf, kuota mekanik ini penuh. Pilih tanggal atau mekanik lain.');
     }

     // 2. CEK BENTROK JAM
     $cekJamBentrok = Booking::where('mekanik_id', $request->mekanik_id)
                             ->where('tanggal_booking', $request->tanggal_booking)
                             ->where('waktu_kedatangan', $request->waktu_kedatangan)
                             ->exists();
     if ($cekJamBentrok) {
         return back()->with('error', 'Maaf, jam ' . $request->waktu_kedatangan . ' sudah dibooking. Pilih jam lain.');
     }

     // 3. UPLOAD DP
     $namaFileDP = null;
     if ($request->hasFile('bukti_dp')) {
         $file = $request->file('bukti_dp');
         $namaFileDP = time() . '_' . $file->getClientOriginalName();
         $file->move(public_path('uploads/dp'), $namaFileDP);
     }

     // 4. NOMOR ANTREAN FCFS
     $nomorAntreanTerakhir = Booking::where('tanggal_booking', $request->tanggal_booking)->max('nomor_antrean');
     $nomorAntreanBaru = $nomorAntreanTerakhir ? $nomorAntreanTerakhir + 1 : 1;

     // 5. SIMPAN KE DATABASE
     Booking::create([
         'customer_id' => Auth::id(),
         'no_telp' => $request->no_telp,
         'no_plat' => $request->no_plat,
         'tipe_motor' => $request->tipe_motor,
         'warna_motor' => $request->warna_motor,
         'layanan_id' => $request->layanan_id,
         'mekanik_id' => $request->mekanik_id,
         'tanggal_booking' => $request->tanggal_booking,
         'waktu_kedatangan' => $request->waktu_kedatangan,
         'bukti_dp' => $namaFileDP,
         'status_pembayaran' => 'Menunggu Verifikasi',
         'status_servis' => 'Menunggu',
         'nomor_antrean' => $nomorAntreanBaru,
     ]);

     return redirect()->route('customer.riwayat')->with('success', 'Booking berhasil! Anda mendapat Antrean #' . $nomorAntreanBaru);
 }
}


<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
    'customer_id', 'mekanik_id', 'layanan_id', 
    'no_telp', 'no_plat', 'tipe_motor', 'warna_motor',
    'tanggal_booking', 'waktu_kedatangan', 'bukti_dp', 
    'status_pembayaran', 'status_servis', 'nomor_antrean'
];
}

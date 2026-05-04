<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('mekanik_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('layanan_id')->constrained('layanans')->onDelete('cascade');

        // Tambahan Data Diri & Kendaraan
        $table->string('no_telp');
        $table->string('no_plat');
        $table->string('tipe_motor');
        $table->string('warna_motor');

        $table->date('tanggal_booking');
        $table->time('waktu_kedatangan');
        $table->string('bukti_dp')->nullable();
        $table->string('status_pembayaran')->default('Menunggu Verifikasi'); 
        $table->string('status_servis')->default('Menunggu');
        $table->integer('nomor_antrean')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

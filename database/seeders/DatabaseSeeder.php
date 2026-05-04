<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat Akun Admin Default
        User::create([
            'name' => 'Admin DS SUSPENSION',
            'username' => 'admin_ds',
            'password' => Hash::make('adminbaik'),
            'role' => 'Admin'
        ]);

        // 2. Membuat Akun Pemilik Default
        User::create([
            'name' => 'Pemilik DS SUSPENSION',
            'username' => 'pemilik_ds',
            'password' => Hash::make('pemilikdssuspension1'),
            'role' => 'Pemilik'
        ]);
    
        User::create([
            'name' => 'Mekanik 1',
            'username' => 'mekanik1',
            'password' => Hash::make('mekanikds1'),
            'role' => 'Mekanik'
        ]);

        User::create([
        'name' => 'Mekanik 2',
        'username' => 'mekanik2',
        'password' => Hash::make('mekanikds2'),
        'role' => 'Mekanik'
        ]);
        
        // 4. Membuat Data Layanan Default
        \App\Models\Layanan::create([
            'nama_layanan' => 'Rebound Shockbreaker Depan',
            'harga' => 150000
        ]);
        \App\Models\Layanan::create([
            'nama_layanan' => 'Rebound Shockbreaker Belakang',
            'harga' => 160000
        ]);
        }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data role user yang sedang login
        $role = Auth::user()->role;

        // Arahkan ke folder view yang sesuai
        if ($role == 'Admin') {
            return view('admin.dashboard');
        } elseif ($role == 'Pemilik') {
            return view('pemilik.dashboard');
        } elseif ($role == 'Mekanik') {
            return view('mekanik.dashboard');
        } elseif ($role == 'Customer') {
            return view('customer.dashboard');
        } else {
            // Jika role tidak dikenali, logout paksa demi keamanan
            Auth::logout();
            return redirect('/')->with('error', 'Akses ditolak!');
        }
    }
}
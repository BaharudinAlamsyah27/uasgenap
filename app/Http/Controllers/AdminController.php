<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        // Mengarahkan ke halaman index.blade.php yang ada di folder admin
        return view('admin.index');
    }

    public function dashboard()
    {
        // Jika Anda memiliki halaman dashboard khusus, bisa ditambahkan di sini
        return view('admin.dashboard');
    }

    public function manageUsers()
    {
        // Fungsi lain untuk mengelola data pengguna jika ada
        return view('admin.users');
    }
}

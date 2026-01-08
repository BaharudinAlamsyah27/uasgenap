<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AdminController;

// Landing Page Routes (User side)

// Halaman utama (Landing Page)
Route::get('/', [LandingController::class, 'index'])->name('landing.index');

// Halaman produk (shop)
Route::get('/shop', [LandingController::class, 'shop'])->name('landing.shop');

// Halaman kontak
Route::get('/contact', [LandingController::class, 'contact'])->name('landing.contact');

// Admin Panel Routes

// Halaman utama admin
Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

// Halaman dashboard admin
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

// Halaman manajemen pengguna
Route::get('/admin/users', [AdminController::class, 'manageUsers'])->name('admin.users');

// Halaman untuk menambah pengguna (optional)
Route::get('/admin/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');

// Halaman untuk melihat laporan atau statistik (optional)
Route::get('/admin/reports', [AdminController::class, 'reports'])->name('admin.reports');

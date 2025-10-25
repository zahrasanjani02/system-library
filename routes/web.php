<?php

use App\Http\Controllers\LoanController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\RoleController; 
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController; 
use App\Http\Controllers\BookItemController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini Anda dapat mendaftarkan rute web untuk aplikasi Anda. Rute
| dimuat oleh RouteServiceProvider dan semuanya akan diberi
| middleware "web". Buat sesuatu yang hebat!
|
*/

// 1. ROUTE PUBLIK (Landing Page)
// Pengunjung melihat halaman selamat datang.
Route::get('/', function () {
    return view('welcome');
});

// 2. ROUTE YANG MEMERLUKAN AUTENTIKASI (Middleware 'auth')
// Semua rute di dalam grup ini hanya bisa diakses setelah login.
Route::middleware('auth')->group(function () {
    // A. ROUTE DASHBOARD DAN PROFILE BAWAAN LARAVEL BREEZE
    Route::get('/dashboard', function () {
        return view('dashboard'); // Tampilkan view dashboard
    })->name('dashboard'); // PENTING: Nama rute ini harus 'dashboard'

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // B. ROUTE KHUSUS ADMIN (Middleware 'permission:...')

    // Route Authors: Memerlukan permission 'book.manage.authors'
    // Hanya Staff Katalog, Manager, atau Admin yang bisa akses CRUD Author.
    Route::middleware('permission:book.manage.authors')->group(function () {
        Route::resource('authors', AuthorController::class)->except(['show']);
    });

    // BARIS BARU: Route Role Management
    // Memerlukan permission 'system.manage.roles'
    Route::middleware('permission:system.manage.roles')->group(function () {
        Route::resource('user-roles', RoleController::class)
            // Mengubah parameter binding dari {user-role} menjadi {user_role}
            ->parameters(['user-roles' => 'user_role'])
            // HAPUS middleware('verified') agar role bisa diakses meskipun email belum diverifikasi
            ->middleware([]); 
    });
    
    // --- BARIS BARU: BOOK MANAGEMENT ---
    // Route Books: Memerlukan permission dasar (book.read.books) untuk melihat daftar
    // Semua aksi di dalam Resource ini akan diizinkan/dicegah di dalam BookController
    Route::resource('book-items', BookItemController::class)->only(['store', 'destroy']);
    Route::resource('books', BookController::class)->except(['destroy'])->middleware('permission:book.read.books');
    
    // Khusus Destroy, biasanya butuh permission yang lebih tinggi
    Route::delete('books/{book}', [BookController::class, 'destroy'])
        ->name('books.destroy')
        ->middleware('permission:book.delete.books');
    // --- AKHIR BOOK MANAGEMENT ---


    // Route Loan Index (Daftar Global Pinjaman): Memerlukan permission 'circulation.read.loans'
    // Hanya Staff/Admin yang boleh melihat daftar global ini.
    Route::get('/loans', [LoanController::class, 'index'])
        ->name('loans.index')
        ->middleware('permission:circulation.read.loans');

    // Route Loan Checkout Form: Memerlukan permission 'circulation.create.loans'
    // Hanya Staff Sirkulasi yang boleh mengakses form ini.
    Route::get('/circulation/checkout', [LoanController::class, 'create'])
        ->name('circulation.create')
        ->middleware('permission:circulation.create.loans');

    // Route Detail Pinjaman: Dilindungi oleh Policy (Policy Check di Controller)
    // Permission check dilakukan di dalam LoanController::show() menggunakan $this->authorize().
    Route::get('/loans/{loan}', [LoanController::class, 'show'])
        ->name('loans.show');
});


// 3. ROUTE AUTENTIKASI BAWAAN (Login, Register, Reset Password, dll.)
// Route ini sudah diatur oleh Laravel Breeze dan terpisah di auth.php.
require __DIR__.'/auth.php';

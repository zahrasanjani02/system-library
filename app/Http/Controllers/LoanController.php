<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    /**
     * Menampilkan daftar semua pinjaman.
     * Route ini sudah diamankan oleh Middleware.
     */
    public function index()
    {
        // User yang mencapai sini dijamin memiliki permission 'circulation.read.loans'
        // Jika Anda ingin Member melihat pinjamannya sendiri di sini, Anda perlu
        // memfilter query berdasarkan ID user (tetapi untuk saat ini, kita ikuti
        // logika Route Global Read).
        $loans = Loan::with('member', 'bookItem')->paginate(20);

        // NOTE: Anda perlu membuat View loans/index.blade.php
        return view('loans.index', compact('loans')); 
    }

    /**
     * Menampilkan detail pinjaman tunggal.
     * Policy check (LoanPolicy::view) dilakukan di sini.
     */
    public function show(Loan $loan)
    {
        // Policy Check:
        // Panggil LoanPolicy::view(). Jika User adalah Staff, Policy akan mengizinkan. 
        // Jika User adalah Member, Policy akan membandingkan ID User dengan Loan::member_id.
        $this->authorize('view', $loan); 

        // Jika lolos otorisasi, tampilkan data pinjaman
        // NOTE: Anda perlu membuat View loans/show.blade.php
        return view('loans.show', compact('loan'));
    }
    
    /**
     * Menampilkan form untuk membuat pinjaman baru (Checkout).
     * Route ini dilindungi oleh Middleware 'permission:circulation.create.loans'.
     */
    public function create()
    {
        // Hanya Staff Sirkulasi yang mencapai sini.
        // NOTE: Anda perlu membuat View circulation/checkout.blade.php
        return view('circulation.checkout');
    }

    // Anda bisa tambahkan metode store, update, destroy di sini, 
    // masing-masing dengan Policy atau Middleware check yang sesuai.
}

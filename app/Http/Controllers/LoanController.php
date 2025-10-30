<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    /**
     * Menampilkan daftar semua pinjaman.
     * Route ini sudah diamankan oleh Middleware.
     */
    public function index()
    {
        // tampilkan semua loans dengan status denda
        $loans = Loan::with(['member', 'book', 'fines'])->paginate(20);
        return view('loans.index', compact('loans'));
    }
    //tambah tombol loan di LoanController
    public function payFine($id, PaymentService $paymentService)
    {
        $loan = Loan::with('fines')->findOrFail($id);
        $fine = $loan->fines()->where('paid', false)->latest()->first();

        if (!$fine) {
            return back()->with('error', 'No unpaid fines found.');
        }

        try {
            $paymentUrl = $paymentService->createPayment($fine);
            return redirect()->away($paymentUrl);
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to process payment: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan detail pinjaman tunggal.
     * Policy check (LoanPolicy::view) dilakukan di sini.
     */
    public function show(Loan $loan)
    {
        $this->authorize('view', $loan);
        $loan->load(['member', 'book', 'fines']);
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
    public function paymentStatus(Request $request)
    {
        $status = $request->query('status'); // success, pending, failed
        $fineId = $request->query('fine_id');
        $fine = \App\Models\Fine::find($fineId);

        return view('loans.payment_status', [
            'fine' => $fine,
        ])->with('payment_status', $status);
    }


    // Anda bisa tambahkan metode store, update, destroy di sini, 
    // masing-masing dengan Policy atau Middleware check yang sesuai.
}

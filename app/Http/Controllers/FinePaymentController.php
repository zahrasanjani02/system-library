<?php

namespace App\Http\Controllers;

use App\Models\FinePayment;
use App\Models\Member;
use App\Models\BookLoan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FinePaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $finePayments = FinePayment::with(['member', 'bookLoan.bookItem.book'])
            ->latest()
            ->paginate(15);

        return view('fine_payments.index', compact('finePayments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $members = Member::where('status', 'Active')->get();

        return view('fine_payments.create', compact('members'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_loan_id' => 'required|exists:book_loans,id',
            'fine_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:CASH,BANK_TRANSFER,CREDIT_CARD,E_WALLET,QRIS',
            'notes' => 'nullable|string'
        ]);

        try {
            // Cek apakah sudah ada denda untuk loan ini yang belum dibayar
            $existingFine = FinePayment::where('book_loan_id', $request->book_loan_id)
                ->where('status', '!=', 'COMPLETED')
                ->first();

            if ($existingFine) {
                return back()->withErrors(['book_loan_id' => 'Denda untuk peminjaman ini sudah ada']);
            }

            // Create fine payment
            FinePayment::create([
                'member_id' => $validated['member_id'],
                'book_loan_id' => $validated['book_loan_id'],
                'fine_amount' => $validated['fine_amount'],
                'status' => 'PENDING',
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            return redirect()->route('finePayments.index')
                ->with('success', 'Denda berhasil dibuat. Total: Rp ' . number_format($validated['fine_amount'], 0, ',', '.'));

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal membuat denda: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(FinePayment $finePayment)
    {
        $finePayment->load(['member', 'bookLoan.bookItem.book']);

        return view('finePayments.show', compact('finePayment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FinePayment $finePayment)
    {
        $members = Member::where('status', 'Active')->get();
        $bookLoans = BookLoan::with('bookItem.book')
            ->where('member_id', $finePayment->member_id)
            ->get();

        return view('finePayments.edit', compact('finePayment', 'members', 'bookLoans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FinePayment $finePayment)
    {
        // Jangan bisa edit jika sudah COMPLETED
        if ($finePayment->status === 'COMPLETED') {
            return back()->with('error', 'Tidak bisa mengubah denda yang sudah lunas');
        }

        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_loan_id' => 'required|exists:book_loans,id',
            'fine_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:CASH,BANK_TRANSFER,CREDIT_CARD,E_WALLET,QRIS',
            'notes' => 'nullable|string'
        ]);

        try {
            $finePayment->update([
                'member_id' => $validated['member_id'],
                'book_loan_id' => $validated['book_loan_id'],
                'fine_amount' => $validated['fine_amount'],
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
                'updated_by' => auth()->id(),
            ]);

            return redirect()->route('finePayments.show', $finePayment)
                ->with('success', 'Denda berhasil diperbarui');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui denda: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FinePayment $finePayment)
    {
        try {
            $finePayment->delete();

            return redirect()->route('finePayments.index')
                ->with('success', 'Denda berhasil dihapus');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus denda: ' . $e->getMessage());
        }
    }

    /**
     * Get overdue loans untuk member (API endpoint)
     */
    public function getOverdueLoans($memberId)
    {
        try {
            $loans = BookLoan::where('member_id', $memberId)
                ->whereNull('return_date')
                ->where('due_date', '<', now())
                ->with('bookItem.book')
                ->get()
                ->map(function ($loan) {
                    $overdayDays = now()->diffInDays($loan->due_date);

                    return [
                        'id' => $loan->id,
                        'book_title' => $loan->bookItem->book->title ?? 'Tidak Diketahui',
                        'due_date' => $loan->due_date->format('d M Y'),
                        'overdue_days' => $overdayDays
                    ];
                });

            return response()->json(['loans' => $loans], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Generate payment link via Midtrans
     */
    public function generatePayment(FinePayment $finePayment)
    {
        // Validasi status
        if ($finePayment->status !== 'PENDING') {
            return back()->with('error', 'Hanya denda dengan status PENDING yang bisa di-generate');
        }

        try {
            // Setup Midtrans (sesuaikan dengan konfigurasi Anda)
            \Midtrans\Config::$serverKey = config('midtrans.server_key');
            \Midtrans\Config::$clientKey = config('midtrans.client_key');
            \Midtrans\Config::$isProduction = config('midtrans.is_production');

            // Prepare transaction data
            $orderId = 'FINE-' . $finePayment->id . '-' . time();

            $transactionDetails = [
                'order_id' => $orderId,
                'gross_amount' => (int) $finePayment->fine_amount,
            ];

            $customerDetails = [
                'first_name' => $finePayment->member->name,
                'email' => $finePayment->member->email,
                'phone' => $finePayment->member->phone,
            ];

            $itemDetails = [
                [
                    'id' => 'FINE-' . $finePayment->id,
                    'price' => (int) $finePayment->fine_amount,
                    'quantity' => 1,
                    'name' => 'Denda Keterlambatan Buku: ' . ($finePayment->bookLoan->bookItem->book->title ?? 'Unknown')
                ]
            ];

            $payload = [
                'transaction_details' => $transactionDetails,
                'customer_details' => $customerDetails,
                'item_details' => $itemDetails,
                'callbacks' => [
                    'finish' => route('finePayments.paymentFinish', $finePayment->id),
                    'error' => route('finePayments.paymentError', $finePayment->id),
                    'pending' => route('finePayments.paymentPending', $finePayment->id),
                ]
            ];

            // Generate Snap Token
            $snapToken = \Midtrans\Snap::getSnapToken($payload);

            // Simpan token dan order_id ke database
            $finePayment->update([
                'snap_token' => $snapToken,
                'midtrans_order_id' => $orderId,
                'status' => 'PROCESSING'
            ]);

            return view('finePayments.payment', [
                'finePayment' => $finePayment,
                'snapToken' => $snapToken,
                'clientKey' => config('midtrans.client_key')
            ]);

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal generate payment: ' . $e->getMessage());
        }
    }

    /**
     * Handle webhook dari Midtrans
     */
    public function webhook(Request $request)
    {
        try {
            $json = json_decode($request->getContent());

            // Verifikasi signature
            $serverKey = config('midtrans.server_key');
            $hash = hash('sha512', $json->order_id . $json->status_code . $json->gross_amount . $serverKey);

            if ($hash !== $json->signature_key) {
                return response()->json(['error' => 'Invalid signature'], 403);
            }

            // Extract fine_payment_id dari order_id (format: FINE-{id}-{time})
            $parts = explode('-', $json->order_id);
            $finePaymentId = $parts[1] ?? null;

            $finePayment = FinePayment::find($finePaymentId);
            if (!$finePayment) {
                return response()->json(['error' => 'Fine payment not found'], 404);
            }

            $transactionStatus = $json->transaction_status;
            $paymentType = $json->payment_type ?? null;

            // Update berdasarkan status dari Midtrans
            if (in_array($transactionStatus, ['capture', 'settlement'])) {
                // Pembayaran berhasil
                $finePayment->update([
                    'status' => 'COMPLETED',
                    'payment_method' => $paymentType,
                    'midtrans_transaction_id' => $json->transaction_id,
                    'response_data' => json_encode($json),
                    'paid_at' => now(),
                    'paid_by' => 'member'
                ]);

                // Update book_loan jika ada
                if ($finePayment->book_loan_id) {
                    $finePayment->bookLoan()->update([
                        'fine_paid' => true,
                        'fine_paid_date' => now()
                    ]);
                }

                \Log::info('Fine payment completed: ' . $finePaymentId);

            } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire'])) {
                // Pembayaran gagal/dibatalkan
                $finePayment->update([
                    'status' => 'FAILED',
                    'midtrans_transaction_id' => $json->transaction_id,
                    'response_data' => json_encode($json)
                ]);

                \Log::info('Fine payment failed: ' . $finePaymentId . ' - Status: ' . $transactionStatus);

            } elseif ($transactionStatus === 'pending') {
                // Menunggu pembayaran
                $finePayment->update([
                    'status' => 'PROCESSING',
                    'midtrans_transaction_id' => $json->transaction_id
                ]);
            }

            return response()->json(['status' => 'ok'], 200);

        } catch (\Exception $e) {
            \Log::error('Webhook error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Callback: Payment success
     */
    public function paymentFinish($id)
    {
        $finePayment = FinePayment::findOrFail($id);

        if ($finePayment->status === 'COMPLETED') {
            return view('finePayments.success', compact('finePayment'));
        }

        return redirect()->route('finePayments.index')
            ->with('warning', 'Status pembayaran belum dikonfirmasi. Silakan tunggu beberapa saat.');
    }

    /**
     * Callback: Payment error
     */
    public function paymentError($id)
    {
        $finePayment = FinePayment::findOrFail($id);

        return view('finePayments.error', compact('finePayment'));
    }

    /**
     * Callback: Payment pending
     */
    public function paymentPending($id)
    {
        $finePayment = FinePayment::findOrFail($id);

        return view('finePayments.pending', compact('finePayment'));
    }

    /**
     * Manual payment input (admin)
     */
    public function manualPayment(FinePayment $finePayment)
    {
        if ($finePayment->status === 'COMPLETED') {
            return back()->with('error', 'Denda sudah lunas');
        }

        return view('finePayments.manualPayment', compact('finePayment'));
    }

    /**
     * Store manual payment
     */
    public function storeManualPayment(Request $request, FinePayment $finePayment)
    {
        $validated = $request->validate([
            'paid_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:CASH,BANK_TRANSFER,CREDIT_CARD,E_WALLET,QRIS',
            'reference_number' => 'nullable|string',
            'paid_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        try {
            // Update fine payment
            $finePayment->update([
                'fine_amount' => $validated['paid_amount'],
                'status' => 'COMPLETED',
                'payment_method' => $validated['payment_method'],
                'paid_at' => $validated['paid_date'],
                'paid_by' => 'admin',
                'notes' => ($finePayment->notes ?? '') . '\n[MANUAL] Ref: ' . ($validated['reference_number'] ?? 'N/A') . ' - ' . ($validated['notes'] ?? ''),
                'updated_by' => auth()->id()
            ]);

            // Update book_loan
            if ($finePayment->book_loan_id) {
                $finePayment->bookLoan()->update([
                    'fine_paid' => true,
                    'fine_paid_date' => now()
                ]);
            }

            return redirect()->route('finePayments.show', $finePayment)
                ->with('success', 'Pembayaran manual berhasil dicatat');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mencatat pembayaran: ' . $e->getMessage());
        }
    }
}
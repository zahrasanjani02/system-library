<?php

namespace App\Http\Controllers;

use App\Models\MembershipType;
use App\Models\Payment;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MembershipPaymentController extends Controller
{
    public function checkout($type_id)
    {
        $type = MembershipType::findOrFail($type_id);
        $member = Auth::user()->member; // asumsi user login punya relasi ke member

        $external_id = 'ORDER-' . strtoupper(uniqid());
        $apiKey = config('services.payment.api_key');

        try {
            $response = Http::withHeaders([
                'X-API-Key' => $apiKey,
                'Accept' => 'application/json',
            ])->withoutVerifying()->post(config('services.payment.base_url') . '/virtual-account/create', [
                        'external_id' => $external_id,
                        'amount' => $type->price,
                        'customer_name' => $member->name,
                        'customer_email' => $member->email,
                        'description' => "Pembayaran Tipe Keanggotaan: {$type->name}",
                        'expired_duration' => config('services.payment.expired_hours'),
                        'metadata' => [
                            'type_id' => $type->id,
                            'member_id' => $member->id
                        ],
                    ]);

            if ($response->failed()) {
                Log::error('Payment API Error', ['body' => $response->body()]);
                return back()->with('error', 'Gagal membuat virtual account, silakan coba lagi.');
            }

            $data = $response->json('data');

            if (!$data || !isset($data['va_number'])) {
                Log::error('Invalid payment API response', ['response' => $response->json()]);
                return back()->with('error', 'Respons pembayaran tidak valid.');
            }

            $payment = Payment::create([
                'member_id' => $member->id,
                'membership_type_id' => $type->id,
                'external_id' => $external_id,
                'va_number' => $data['va_number'],
                'amount' => $data['amount'] ?? $type->price,
                'status' => $data['status'] ?? 'PENDING',
                'payment_url' => $data['payment_url'] ?? null,
                'expired_at' => $data['expired_at'] ?? now()->addDay(),
            ]);

            return view('payments.checkout', compact('type', 'payment'));
        } catch (\Throwable $e) {
            Log::error('Payment Checkout Error', ['error' => $e->getMessage()]);
            return back()->with('error', 'Terjadi kesalahan saat membuat pembayaran.');
        }
    }
}

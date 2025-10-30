<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\Fine;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    protected $baseUrl;
    protected $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('services.payment.base_url', 'https://payment-dummy.doovera.com/api');
        $this->apiKey = config('services.payment.api_key', 'dummy_api_key');
    }
    /**
     * Membuat request ke Payment Gateway untuk membuat pembayaran denda.
     */
    public function createPayment(Fine $fine)
    {
        // Pastikan Fine belum dibayar
        if ($fine->paid) {
            throw new \Exception('Fine already paid.');
        }

        // Data yang akan dikirim ke Payment Gateway
        $payload = [
            'external_id' => 'fine-' . $fine->id,
            'amount' => (int) $fine->amount,
            'description' => $fine->description,
            'payer_email' => $fine->loan->member->email ?? 'no-reply@example.com',
            'success_redirect_url' => route('payment.status', ['status' => 'success', 'fine_id' => $fine->id]),
            'failure_redirect_url' => route('payment.status', ['status' => 'failed', 'fine_id' => $fine->id]),
            'callback_url' => route('payment.webhook'), // untuk webhook dari gateway
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])->post($this->baseUrl . '/create-payment', $payload);

            if (!$response->successful()) {
                Log::error('Payment Gateway Error', ['response' => $response->json()]);
                throw new \Exception('Failed to create payment request.');
            }

            $data = $response->json();

            // Simpan payment_reference jika tersedia
            $fine->update([
                'payment_reference' => $data['payment_reference'] ?? null,
            ]);

            return $data['payment_url'] ?? null;

        } catch (\Exception $e) {
            Log::error('PaymentService Error: ' . $e->getMessage());
            throw new \Exception('Payment service failed: ' . $e->getMessage());
        }
    }

}

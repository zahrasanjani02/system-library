<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function handlePayment(Request $request)
    {
        try {
            Log::info('Webhook received', $request->all());

            $signature = $request->header('X-Webhook-Signature');
            $webhookSecret = config('services.payment.webhook_secret');

            if (empty($signature) || empty($webhookSecret)) {
                return response()->json(['error' => 'Missing signature or secret'], 400);
            }

            $payload = $request->getContent();
            $expectedSignature = hash_hmac('sha256', $payload, $webhookSecret);

            if (!hash_equals($expectedSignature, $signature)) {
                return response()->json(['error' => 'Invalid signature'], 401);
            }

            $event = $request->input('event');
            $data = $request->input('data', []);
            $externalId = $data['external_id'] ?? null;

            if (!$externalId) {
                return response()->json(['error' => 'Missing external_id'], 422);
            }

            $payment = Payment::where('external_id', $externalId)->first();

            if (!$payment) {
                return response()->json(['error' => 'Payment not found'], 404);
            }

            match ($event) {
                'payment.success' => $this->handleSuccess($payment),
                'payment.expired' => $payment->update(['status' => 'expired']),
                'payment.cancelled' => $payment->update(['status' => 'cancelled']),
                default => Log::warning('Unknown webhook event', ['event' => $event]),
            };

            return response()->json(['message' => 'Webhook processed successfully'], 200);
        } catch (\Throwable $e) {
            Log::error('Webhook error', ['message' => $e->getMessage()]);
            return response()->json(['error' => 'Server error'], 500);
        }
    }

    protected function handleSuccess($payment)
    {
        $payment->update(['status' => 'paid', 'paid_at' => now()]);
        $member = $payment->member;
        $member->update(['status' => 'Active']);
        Log::info('Payment success processed', ['payment_id' => $payment->id]);
    }
}

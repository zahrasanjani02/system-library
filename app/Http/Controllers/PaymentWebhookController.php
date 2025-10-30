<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fine;
use Illuminate\Support\Facades\Log;

class PaymentWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $signature = $request->header('X-Webhook-Signature');
        $secret = config('services.payment.webhook_secret', env('PAYMENT_WEBHOOK_SECRET'));

        // Verifikasi keamanan webhook
        if ($signature !== hash_hmac('sha256', $request->getContent(), $secret)) {
            Log::warning('Invalid payment webhook signature');
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $data = $request->all();
        Log::info('Payment Webhook Received', $data);

        // Pastikan external_id sesuai format fine-{id}
        if (isset($data['external_id']) && str_starts_with($data['external_id'], 'fine-')) {
            $fineId = str_replace('fine-', '', $data['external_id']);
            $fine = Fine::find($fineId);

            if ($fine) {
                if ($data['status'] === 'PAID' || $data['status'] === 'SUCCESS') {
                    $fine->update(['paid' => true]);
                    Log::info("Fine ID {$fine->id} marked as paid.");
                }
            }
        }
        return response()->json(['message' => 'Webhook processed successfully.']);
    }
}

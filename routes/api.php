<?php

use App\Http\Controllers\PaymentWebhookController;

Route::post('/payment-webhook', [PaymentWebhookController::class, 'handle'])
    ->name('payment.webhook');

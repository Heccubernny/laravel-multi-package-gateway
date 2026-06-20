<?php

use Illuminate\Support\Facades\Route;
use PaymentGateway\MultiPayment\Http\Controllers\PaymentWebhookController;

Route::group(['prefix' => 'api/payment', 'middleware' => ['api']], function () {
    // Webhook endpoints
    Route::post('xpresspay-webhook', [PaymentWebhookController::class, 'xpresspayWebhook']);
    Route::post('upperlink-webhook', [PaymentWebhookController::class, 'upperlinkWebhook']);

    // Callback endpoints (can support GET or POST depending on gateway setup)
    Route::match(['get', 'post'], 'xpresspay-callback', [PaymentWebhookController::class, 'xpresspayCallback']);
    Route::match(['get', 'post'], 'upperlink-callback', [PaymentWebhookController::class, 'upperlinkCallback']);
});

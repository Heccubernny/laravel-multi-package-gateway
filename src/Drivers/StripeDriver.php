<?php

namespace PaymentGateway\MultiPayment\Drivers;

use Illuminate\Support\Facades\Log;

class StripeDriver extends BaseDriver
{
    public function initializeTransaction(array $data): array
    {
        Log::info("Stripe Initialize Transaction: " . json_encode($data));
        // Real implementation would create a Stripe Checkout Session
        return [
            'status' => 'success',
            'id' => 'cs_test_' . uniqid(),
            'url' => 'https://checkout.stripe.com/pay/' . uniqid()
        ];
    }

    public function verifyTransaction(string $reference): array
    {
        Log::info("Stripe Verify Transaction: " . $reference);
        return [
            'status' => 'succeeded',
            'id' => $reference,
            'amount_received' => 1000,
            'metadata' => [
                'payment_id' => 1,
                'user_id' => 1
            ]
        ];
    }
}

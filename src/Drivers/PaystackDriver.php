<?php

namespace PaymentGateway\MultiPayment\Drivers;

use Illuminate\Support\Facades\Log;

class PaystackDriver extends BaseDriver
{
    public function initializeTransaction(array $data): array
    {
        Log::info("Paystack Initialize Transaction: " . json_encode($data));
        // Real implementation would POST to Paystack API
        return [
            'status' => true,
            'message' => 'Authorization URL created',
            'data' => [
                'authorization_url' => 'https://checkout.paystack.com/' . uniqid(),
                'access_code' => uniqid(),
                'reference' => $data['reference'] ?? uniqid('PAY-')
            ]
        ];
    }

    public function verifyTransaction(string $reference): array
    {
        Log::info("Paystack Verify Transaction: " . $reference);
        return [
            'status' => true,
            'message' => 'Verification successful',
            'data' => [
                'status' => 'success',
                'reference' => $reference,
                'amount' => 1000,
                'metadata' => [
                    'payment_id' => 1,
                    'user_id' => 1
                ]
            ]
        ];
    }
}

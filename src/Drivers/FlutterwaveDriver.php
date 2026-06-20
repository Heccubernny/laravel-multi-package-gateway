<?php

namespace PaymentGateway\MultiPayment\Drivers;

use Illuminate\Support\Facades\Log;

class FlutterwaveDriver extends BaseDriver
{
    public function initializeTransaction(array $data): array
    {
        Log::info("Flutterwave Initialize Transaction: " . json_encode($data));
        // Real implementation would POST to Flutterwave API
        return [
            'status' => 'success',
            'message' => 'Hosted Link Created',
            'data' => [
                'link' => 'https://checkout.flutterwave.com/pay/' . uniqid()
            ]
        ];
    }

    public function verifyTransaction(string $reference): array
    {
        Log::info("Flutterwave Verify Transaction: " . $reference);
        return [
            'status' => 'success',
            'message' => 'Tx queried',
            'data' => [
                'status' => 'successful',
                'tx_ref' => $reference,
                'amount' => 1000,
                'meta' => [
                    'payment_id' => 1,
                    'user_id' => 1
                ]
            ]
        ];
    }
}

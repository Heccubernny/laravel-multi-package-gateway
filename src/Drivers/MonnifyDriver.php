<?php

namespace PaymentGateway\MultiPayment\Drivers;

use Illuminate\Support\Facades\Log;

class MonnifyDriver extends BaseDriver
{
    public function initializeTransaction(array $data): array
    {
        Log::info("Monnify Initialize Transaction: " . json_encode($data));
        // Real implementation would POST to Monnify API
        return [
            'requestSuccessful' => true,
            'responseMessage' => 'Mock Monnify Init Successful',
            'responseBody' => [
                'checkoutUrl' => 'https://sandbox.monnify.com/checkout/' . uniqid(),
                'transactionReference' => $data['reference'] ?? uniqid('MON-')
            ]
        ];
    }

    public function verifyTransaction(string $reference): array
    {
        Log::info("Monnify Verify Transaction: " . $reference);
        return [
            'requestSuccessful' => true,
            'responseMessage' => 'Mock Monnify Verify Successful',
            'responseBody' => [
                'paymentStatus' => 'PAID',
                'amount' => 1000,
                'transactionReference' => $reference,
                'metaData' => [
                    'payment_id' => 1,
                    'user_id' => 1
                ]
            ]
        ];
    }
}

<?php

namespace PaymentGateway\MultiPayment\Drivers;

use Illuminate\Support\Facades\Log;

class XpressPayDriver extends BaseDriver
{
    /**
     * Boot the driver and validate configuration.
     *
     * @return void
     * @throws \PaymentGateway\MultiPayment\Exceptions\InvalidConfigurationException
     */
    protected function boot(): void
    {
        $this->validateConfig(['payment_url', 'verify_url', 'api_key', 'merchant_id']);
    }

    /**
     * Initialize transaction (CamelCase interface method).
     *
     * @param array $data
     * @return array
     */
    public function initializeTransaction(array $data): array
    {
        // Add publicKey to data as required
        $data['publicKey'] = $this->config['api_key'];

        $payload = json_encode($data);
        $url = $this->config['payment_url'];
        $headers = [
            "content-type: application/json",
            "Authorization: Bearer " . $this->config['api_key'],
        ];

        Log::info("Payload: XpressPay paygate initialize: " . $payload);

        try {
            $response = $this->makeCurlRequest($url, $payload, $headers, 'POST');
            $decoded = json_decode($response, true);

            if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
                Log::error("XpressPay initialize response is not valid JSON. Raw response: " . $response);
                return [
                    'responseCode' => '99',
                    'responseMessage' => 'Invalid JSON response from gateway server.',
                    'data' => null
                ];
            }

            return $decoded;
        } catch (\Exception $e) {
            Log::error("Error: XpressPay paygate initialize: " . $e->getMessage());
            return [
                'responseCode' => '99',
                'responseMessage' => $e->getMessage(),
                'data' => null
            ];
        }
    }

    /**
     * Verify transaction (CamelCase interface method).
     *
     * @param string $reference
     * @return array
     */
    public function verifyTransaction(string $reference): array
    {
        $url = $this->config['verify_url'];
        $payload = json_encode([
            'TransactionId' => (string) $reference,
        ]);
        $headers = [
            "content-type: application/json",
            "Authorization: Bearer " . $this->config['api_key'],
        ];

        Log::info("Payload: XpressPay paygate verifyTransaction: " . $payload);

        try {
            $response = $this->makeCurlRequest($url, $payload, $headers, 'POST');
            $decoded = json_decode($response, true);

            if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
                Log::error("XpressPay verify response is not valid JSON. Raw response: " . $response);
                return [
                    'responseCode' => '99',
                    'responseMessage' => 'Invalid JSON response from gateway server during verification.',
                    'data' => null
                ];
            }

            return $decoded;
        } catch (\Exception $e) {
            Log::error("Error: XpressPay paygate verifyTransaction: " . $e->getMessage());
            return [
                'responseCode' => '99',
                'responseMessage' => $e->getMessage(),
                'data' => null
            ];
        }
    }

    /**
     * Alias for initializeTransaction to match snake_case request.
     *
     * @param array $data
     * @return array
     */
    public function initialize_transaction(array $data): array
    {
        return $this->initializeTransaction($data);
    }

    /**
     * Alias for verifyTransaction to match snake_case request.
     *
     * @param string $reference
     * @return array
     */
    public function verify_transaction(string $reference): array
    {
        return $this->verifyTransaction($reference);
    }
}


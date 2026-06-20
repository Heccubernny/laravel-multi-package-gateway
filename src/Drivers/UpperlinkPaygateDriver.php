<?php

namespace PaymentGateway\MultiPayment\Drivers;

use Illuminate\Support\Facades\Log;

class UpperlinkPaygateDriver extends BaseDriver
{
    /**
     * Boot the driver and validate configuration.
     *
     * @return void
     * @throws \PaymentGateway\MultiPayment\Exceptions\InvalidConfigurationException
     */
    protected function boot(): void
    {
        $this->validateConfig(['checkout_url', 'requery_url', 'username', 'password', 'ref']);
    }

    /**
     * Initialize transaction.
     *
     * @param array $data
     * @return array
     */
    public function initializeTransaction(array $data): array
    {
        $payload = json_encode($data);
        $url = $this->config['checkout_url'];
        
        $auth = base64_encode($this->config['username'] . ":" . $this->config['password']);
        $headers = [
            "content-type: application/json",
            "Authorization: Basic " . $auth,
        ];

        Log::info("Payload: Upperlink paygate payment initialize: " . $payload);

        try {
            $response = $this->makeCurlRequest($url, $payload, $headers, 'POST');
            $decoded = json_decode($response, true);

            if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
                Log::error("Upperlink initialize response is not valid JSON. Raw response: " . $response);
                return [
                    'code' => '500',
                    'message' => 'Invalid JSON response from gateway server.',
                    'data' => null
                ];
            }

            return $decoded;
        } catch (\Exception $e) {
            Log::error("Error: Upperlink paygate payment: " . $e->getMessage());
            return [
                'code' => '500',
                'message' => $e->getMessage(),
                'data' => null
            ];
        }
    }

    /**
     * Verify transaction.
     *
     * @param string $reference
     * @return array
     */
    public function verifyTransaction(string $reference): array
    {
        $merchantId = $this->config['ref'];
        $url = $this->config['requery_url'] . '?merchantId=' . urlencode($merchantId) . '&ref=' . urlencode($reference);

        $auth = base64_encode($this->config['username'] . ":" . $this->config['password']);
        $headers = [
            "content-type: application/json",
            "Authorization: Basic " . $auth,
        ];

        Log::info("Requesting Upperlink verification URL: " . $url);

        try {
            $response = $this->makeCurlRequest($url, null, $headers, 'GET');
            $decoded = json_decode($response, true);

            if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
                Log::error("Upperlink verification response is not valid JSON. Raw response: " . $response);
                return [
                    'transactionStatus' => '99',
                    'message' => 'Invalid JSON response from gateway server during verification.'
                ];
            }

            return $decoded;
        } catch (\Exception $e) {
            Log::error("Error: Upperlink paygate verifyTransaction: " . $e->getMessage());
            return [
                'transactionStatus' => '99',
                'message' => $e->getMessage()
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


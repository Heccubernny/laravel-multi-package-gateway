<?php

namespace PaymentGateway\MultiPayment\Drivers;

use PaymentGateway\MultiPayment\Contracts\PaymentGatewayInterface;
use PaymentGateway\MultiPayment\Exceptions\InvalidConfigurationException;
use PaymentGateway\MultiPayment\Exceptions\PaymentApiException;
use Illuminate\Support\Facades\Log;

abstract class BaseDriver implements PaymentGatewayInterface
{
    /**
     * Configuration settings for the gateway driver.
     *
     * @var array
     */
    protected $config;

    /**
     * Constructor.
     *
     * @param array $config
     */
    public function __construct(array $config)
    {
        $this->config = $config;
        $this->boot();
    }

    /**
     * Optional boot method for drivers to execute validation logic.
     *
     * @return void
     */
    protected function boot(): void
    {
        // Can be overridden by child classes
    }

    /**
     * Get the active driver configuration.
     *
     * @return array
     */
    public function getConfig(): array
    {
        return $this->config;
    }

    /**
     * Set/override the driver configuration at runtime.
     *
     * @param array $config
     * @return $this
     */
    public function setConfig(array $config)
    {
        $this->config = array_merge($this->config, $config);
        $this->boot(); // Re-run validation logic
        return $this;
    }

    /**
     * Fluent alias for setConfig.
     *
     * @param array $config
     * @return $this
     */
    public function withConfig(array $config)
    {
        return $this->setConfig($config);
    }

    /**
     * Validate that required configuration keys are present and not empty.
     *
     * @param array $requiredKeys
     * @throws InvalidConfigurationException
     */
    protected function validateConfig(array $requiredKeys): void
    {
        $missingKeys = [];

        foreach ($requiredKeys as $key) {
            if (!isset($this->config[$key]) || trim((string) $this->config[$key]) === '') {
                $missingKeys[] = $key;
            }
        }

        if (!empty($missingKeys)) {
            $gatewayName = str_replace(['PaymentGateway\\MultiPayment\\Drivers\\', 'Driver'], '', get_class($this));
            throw new InvalidConfigurationException(
                "Missing required configuration key(s) for {$gatewayName} payment driver: " . implode(', ', $missingKeys)
            );
        }
    }

    /**
     * Perform an HTTP Request using cURL with robust error handling.
     *
     * @param string $url
     * @param string|null $data JSON payload or query parameters
     * @param array $headers
     * @param string $method
     * @return string
     * @throws PaymentApiException
     */
    protected function makeCurlRequest(string $url, ?string $data, array $headers, string $method = 'POST'): string
    {
        $ch = curl_init();

        if ($ch === false) {
            Log::error("Failed to initialize cURL handle for {$url}");
            throw new PaymentApiException("Could not initialize cURL transfer session.");
        }

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_URL, $url);

        if (strtoupper($method) === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        } elseif (strtoupper($method) === 'GET') {
            curl_setopt($ch, CURLOPT_HTTPGET, true);
        }

        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0); // SSL verification disabled matching original app logic
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30); // 30 seconds request timeout

        $response = curl_exec($ch);
        
        if ($response === false) {
            $error = curl_error($ch);
            curl_close($ch);
            Log::error("cURL Error [{$method}] to {$url}: {$error}");
            throw new PaymentApiException("Network connection error: " . $error);
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // Throw an API Exception if the server responds with a client or server error (>= 400)
        if ($httpCode >= 400) {
            Log::error("Payment API returned HTTP error code {$httpCode} for {$url}. Response: {$response}");
            
            // Check if response is JSON, and extract message if available
            $decodedResponse = json_decode($response, true);
            $errorMessage = $decodedResponse['message'] 
                ?? $decodedResponse['responseMessage'] 
                ?? $decodedResponse['error']['message'] 
                ?? "HTTP request failed with status code {$httpCode}";
                
            throw new PaymentApiException($errorMessage, $httpCode);
        }

        return $response;
    }
}


<?php

namespace PaymentGateway\MultiPayment\Events;

use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;

class PaymentSuccessful
{
    use Dispatchable, SerializesModels;

    /**
     * The payment gateway name (e.g. xpresspay, upperlink).
     *
     * @var string
     */
    public $gateway;

    /**
     * The transaction reference/ID.
     *
     * @var string
     */
    public $reference;

    /**
     * Parsed metadata (e.g. user_id, payment_id, etc.).
     *
     * @var array
     */
    public $metadata;

    /**
     * Raw gateway response.
     *
     * @var array
     */
    public $rawResponse;

    /**
     * Create a new event instance.
     *
     * @param string $gateway
     * @param string $reference
     * @param array $metadata
     * @param array $rawResponse
     */
    public function __construct(string $gateway, string $reference, array $metadata, array $rawResponse)
    {
        $this->gateway = $gateway;
        $this->reference = $reference;
        $this->metadata = $metadata;
        $this->rawResponse = $rawResponse;
    }
}

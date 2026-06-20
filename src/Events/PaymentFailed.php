<?php

namespace PaymentGateway\MultiPayment\Events;

use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;

class PaymentFailed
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
     * Reason for failure.
     *
     * @var string
     */
    public $message;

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
     * @param string $message
     * @param array $rawResponse
     */
    public function __construct(string $gateway, string $reference, string $message, array $rawResponse)
    {
        $this->gateway = $gateway;
        $this->reference = $reference;
        $this->message = $message;
        $this->rawResponse = $rawResponse;
    }
}

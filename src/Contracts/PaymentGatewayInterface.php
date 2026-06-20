<?php

namespace PaymentGateway\MultiPayment\Contracts;

interface PaymentGatewayInterface
{
    /**
     * Initialize a checkout transaction.
     *
     * @param array $data
     * @return array
     */
    public function initializeTransaction(array $data): array;

    /**
     * Verify a transaction via reference.
     *
     * @param string $reference
     * @return array
     */
    public function verifyTransaction(string $reference): array;
}

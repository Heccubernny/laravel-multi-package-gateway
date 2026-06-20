<?php

namespace PaymentGateway\MultiPayment\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \PaymentGateway\MultiPayment\Contracts\PaymentGatewayInterface driver(string|null $driver = null)
 * @method static array initializeTransaction(array $data)
 * @method static array verifyTransaction(string $reference)
 *
 * @see \PaymentGateway\MultiPayment\PaymentManager
 */
class PaymentGateway extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'payment-gateway';
    }
}

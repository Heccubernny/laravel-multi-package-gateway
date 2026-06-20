<?php

namespace PaymentGateway\MultiPayment;

use Illuminate\Support\Manager;
use PaymentGateway\MultiPayment\Drivers\MonnifyDriver;
use PaymentGateway\MultiPayment\Drivers\StripeDriver;
use PaymentGateway\MultiPayment\Drivers\PaystackDriver;
use PaymentGateway\MultiPayment\Drivers\XpressPayDriver;
use PaymentGateway\MultiPayment\Drivers\UpperlinkPaygateDriver;
use PaymentGateway\MultiPayment\Drivers\FlutterwaveDriver;

class PaymentManager extends Manager
{
    /**
     * Get the default driver name.
     *
     * @return string
     */
    public function getDefaultDriver()
    {
        return $this->config->get('payment-gateway.default', 'paystack');
    }

    /**
     * Create Monnify driver instance.
     *
     * @return MonnifyDriver
     */
    public function createMonnifyDriver()
    {
        return new MonnifyDriver(
            $this->config->get('payment-gateway.gateways.monnify', [])
        );
    }

    /**
     * Create Stripe driver instance.
     *
     * @return StripeDriver
     */
    public function createStripeDriver()
    {
        return new StripeDriver(
            $this->config->get('payment-gateway.gateways.stripe', [])
        );
    }

    /**
     * Create Paystack driver instance.
     *
     * @return PaystackDriver
     */
    public function createPaystackDriver()
    {
        return new PaystackDriver(
            $this->config->get('payment-gateway.gateways.paystack', [])
        );
    }

    /**
     * Create XpressPay driver instance.
     *
     * @return XpressPayDriver
     */
    public function createXpresspayDriver()
    {
        return new XpressPayDriver(
            $this->config->get('payment-gateway.gateways.xpresspay', [])
        );
    }

    /**
     * Create Upperlink Paygate driver instance.
     *
     * @return UpperlinkPaygateDriver
     */
    public function createUpperlinkDriver()
    {
        return new UpperlinkPaygateDriver(
            $this->config->get('payment-gateway.gateways.upperlink', [])
        );
    }

    /**
     * Create Flutterwave driver instance.
     *
     * @return FlutterwaveDriver
     */
    public function createFlutterwaveDriver()
    {
        return new FlutterwaveDriver(
            $this->config->get('payment-gateway.gateways.flutterwave', [])
        );
    }
}

<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Payment Gateway
    |--------------------------------------------------------------------------
    |
    | This option controls the default payment gateway that will be used
    | when initializing transactions.
    |
    */

    'default' => env('PAYMENT_DEFAULT_GATEWAY', 'paystack'),

    /*
    |--------------------------------------------------------------------------
    | Webhook Safety Delay
    |--------------------------------------------------------------------------
    |
    | Delay in seconds before running webhook verification to avoid race
    | conditions with the user redirect callback.
    |
    */
    'webhook_sleep_seconds' => env('PAYMENT_WEBHOOK_SLEEP', 5),

    /*
    |--------------------------------------------------------------------------
    | Payment Gateways Configurations
    |--------------------------------------------------------------------------
    |
    | Here you may configure the credentials and settings for each of the
    | supported payment gateways.
    |
    */

    'gateways' => [

        'monnify' => [
            'base_url' => env('MONNIFY_BASE_URL', 'https://sandbox.monnify.com'),
            'api_key' => env('MONNIFY_API_KEY'),
            'secret_key' => env('MONNIFY_SECRET_KEY'),
            'contract_code' => env('MONNIFY_CONTRACT_CODE'),
            'redirect_url' => env('MONNIFY_REDIRECT_URL'),
        ],

        'stripe' => [
            'secret_key' => env('STRIPE_SECRET_KEY'),
            'public_key' => env('STRIPE_PUBLIC_KEY'),
            'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
            'currency' => env('STRIPE_CURRENCY', 'USD'),
            'redirect_url' => env('STRIPE_REDIRECT_URL'),
        ],

        'paystack' => [
            'base_url' => env('PAYSTACK_BASE_URL', 'https://api.paystack.co'),
            'public_key' => env('PAYSTACK_PUBLIC_KEY'),
            'secret_key' => env('PAYSTACK_SECRET_KEY'),
            'merchant_email' => env('PAYSTACK_MERCHANT_EMAIL'),
            'redirect_url' => env('PAYSTACK_REDIRECT_URL'),
        ],

        'xpresspay' => [
            'payment_url' => env('XPRESSPAY_PAYMENT_URL'),
            'verify_url' => env('XPRESSPAY_VERIFY_URL'),
            'api_key' => env('XPRESSPAY_API_KEY'),
            'merchant_id' => env('XPRESSPAY_MERCHANT_ID'),
            'redirect_url' => env('XPRESSPAY_REDIRECT_URL'),
        ],

        'upperlink' => [
            'checkout_url' => env('UPPERLINK_CHECKOUT_URL'),
            'requery_url' => env('UPPERLINK_REQUERY_URL'),
            'username' => env('UPPERLINK_CHECKOUT_USERNAME'),
            'password' => env('UPPERLINK_CHECKOUT_PASSWORD'),
            'ref' => env('UPPERLINK_REF'),
            'redirect_url' => env('UPPERLINK_REDIRECT_URL'),
        ],

        'flutterwave' => [
            'base_url' => env('FLUTTERWAVE_BASE_URL', 'https://api.flutterwave.com/v3'),
            'public_key' => env('FLUTTERWAVE_PUBLIC_KEY'),
            'secret_key' => env('FLUTTERWAVE_SECRET_KEY'),
            'encryption_key' => env('FLUTTERWAVE_ENCRYPTION_KEY'),
            'redirect_url' => env('FLUTTERWAVE_REDIRECT_URL'),
        ],

    ],

];

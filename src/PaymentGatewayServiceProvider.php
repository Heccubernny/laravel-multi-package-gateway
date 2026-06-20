<?php

namespace PaymentGateway\MultiPayment;

use Illuminate\Support\ServiceProvider;

class PaymentGatewayServiceProvider extends ServiceProvider
{
    /**
     * Register any package services.
     *
     * @return void
     */
    public function register()
    {
        // Merge package configuration
        $this->mergeConfigFrom(
            __DIR__ . '/../config/payment-gateway.php', 'payment-gateway'
        );

        // Bind the PaymentManager singleton
        $this->app->singleton('payment-gateway', function ($app) {
            return new PaymentManager($app);
        });
    }

    /**
     * Bootstrap any package services.
     *
     * @return void
     */
    public function boot()
    {
        // Publish configuration file
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/payment-gateway.php' => config_path('payment-gateway.php'),
            ], 'payment-gateway-config');
        }

        // Load package routes
        $this->loadRoutesFrom(__DIR__ . '/../routes/api.php');
    }
}

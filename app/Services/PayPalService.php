<?php

namespace App\Services;

use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PayPalService
{
    protected $provider;

    public function __construct()
    {
        $this->provider = new PayPalClient;
        
        $config = [
            'mode' => config('paypal.mode'),
            'sandbox' => [
                'client_id' => config('paypal.sandbox.client_id'),
                'client_secret' => config('paypal.sandbox.client_secret'),
            ],
            'live' => [
                'client_id' => config('paypal.live.client_id'),
                'client_secret' => config('paypal.live.client_secret'),
            ],
            'currency' => config('paypal.currency'),
        ];

        $this->provider->setApiCredentials($config);
        
        try {
            $token = $this->provider->getAccessToken();
            $this->provider->setAccessToken($token);
        } catch (\Exception $e) {
            throw new \Exception('PayPal service unavailable');
        }
    }

    public function createOrder($amount, $description)
    {
        try {
            $response = $this->provider->createOrder([
                'intent' => 'CAPTURE',
                'purchase_units' => [
                    [
                        'amount' => [
                            'currency_code' => config('paypal.currency'),
                            'value' => $amount
                        ],
                        'description' => $description
                    ]
                ]
            ]);

            if (isset($response['id']) && $response['id'] != null) {
                return $response['id'];
            }

            throw new \Exception('Failed to create PayPal order');

        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function capturePayment($orderId)
    {
        try {
            $response = $this->provider->capturePaymentOrder($orderId);
            
            if (isset($response['status']) && $response['status'] == 'COMPLETED') {
                return $response;
            }

            throw new \Exception('Payment capture failed');

        } catch (\Exception $e) {
            throw $e;
        }
    }
}
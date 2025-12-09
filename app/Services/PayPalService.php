<?php

namespace App\Services;

use PayPalCheckoutSdk\Core\PayPalHttpClient;
use PayPalCheckoutSdk\Core\SandboxEnvironment;
use PayPalCheckoutSdk\Core\ProductionEnvironment;
use PayPalCheckoutSdk\Orders\OrdersCreateRequest;
use PayPalCheckoutSdk\Orders\OrdersCaptureRequest;

class PayPalService
{
    private $client;

    public function __construct()
    {
        $clientId = config('services.paypal.sandbox.client_id');
        $clientSecret = config('services.paypal.sandbox.client_secret');
        
        if (config('services.paypal.mode') === 'live') {
            $environment = new ProductionEnvironment($clientId, $clientSecret);
        } else {
            $environment = new SandboxEnvironment($clientId, $clientSecret);
        }
        
        $this->client = new PayPalHttpClient($environment);
    }

    public function createOrder($amount, $currency = 'USD', $customerInfo = [])
    {
        $request = new OrdersCreateRequest();
        $request->prefer('return=representation');
        
        // Prepare purchase units with customer information
        $purchaseUnit = [
            "reference_id" => uniqid(),
            "amount" => [
                "value" => number_format($amount, 2, '.', ''),
                "currency_code" => $currency
            ]
        ];
        
        // Add customer information if provided
        if (!empty($customerInfo)) {
            $purchaseUnit["description"] = "Order for " . ($customerInfo['name'] ?? 'Customer');
            
            // Add payer information
            $payer = [];
            if (!empty($customerInfo['name'])) {
                $payer["name"] = [
                    "given_name" => explode(' ', $customerInfo['name'])[0] ?? '',
                    "surname" => implode(' ', array_slice(explode(' ', $customerInfo['name']), 1)) ?? ''
                ];
            }
            
            if (!empty($customerInfo['email'])) {
                $payer["email_address"] = $customerInfo['email'];
            }
            
            if (!empty($payer)) {
                $request->body["payer"] = $payer;
            }
            
            // Add shipping information if provided
            if (!empty($customerInfo['shipping_address'])) {
                $purchaseUnit["shipping"] = [
                    "name" => [
                        "full_name" => $customerInfo['name'] ?? 'Customer'
                    ],
                    "address" => [
                        "address_line_1" => $customerInfo['shipping_address'],
                        "admin_area_2" => "City",
                        "admin_area_1" => "State",
                        "postal_code" => "12345",
                        "country_code" => "US"
                    ]
                ];
            }
        }
        
        $request->body = [
            "intent" => "CAPTURE",
            "purchase_units" => [$purchaseUnit],
            "application_context" => [
                "cancel_url" => route('checkout.cancel'),
                "return_url" => route('checkout.return')
            ]
        ];

        try {
            $response = $this->client->execute($request);
            return $response;
        } catch (\Exception $e) {
            \Log::error('PayPal Order Creation Error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function captureOrder($orderId)
    {
        $request = new OrdersCaptureRequest($orderId);
        $request->prefer('return=representation');

        try {
            $response = $this->client->execute($request);
            return $response;
        } catch (\Exception $e) {
            \Log::error('PayPal Order Capture Error: ' . $e->getMessage());
            throw $e;
        }
    }
}
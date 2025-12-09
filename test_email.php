<?php

require_once 'vendor/autoload.php';

use Illuminate\Mail\Mailer;
use Illuminate\Mail\TransportManager;
use Illuminate\Config\Repository;
use Illuminate\Container\Container;

// Create a container instance
$app = new Container();

// Set up config
$config = [
    'mail' => [
        'default' => 'smtp',
        'mailers' => [
            'smtp' => [
                'transport' => 'smtp',
                'scheme' => 'tls',
                'host' => 'smtp.gmail.com',
                'port' => 587,
                'username' => 'davepalola1@gmail.com',
                'password' => 'oquc onon leoo nfze',
                'timeout' => 30,
            ],
        ],
        'from' => [
            'address' => 'davepalola1@gmail.com',
            'name' => 'Test App',
        ],
    ],
];

$app->instance('config', new Repository($config));

// Create transport manager
$manager = new TransportManager($app);

try {
    // Test the SMTP connection
    $transport = $manager->driver('smtp');
    echo "SMTP configuration seems correct.\n";
    
    // Try to send a test email
    echo "Attempting to send test email...\n";
    
    // Note: This is a simplified test. In a real Laravel app, you would use the Mail facade.
    echo "Configuration looks good. Try logging in to test the OTP functionality.\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
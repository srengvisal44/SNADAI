<?php
session_start();
require_once('vendor/autoload.php'); // Stripe PHP SDK
header('Content-Type: application/json');

if (empty($_SESSION['cart'])) {
    echo json_encode(['error' => 'Cart is empty']);
    exit;
}

// Calculate total in cents
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += floatval($item['price']) * intval($item['qty']);
}

\Stripe\Stripe::setApiKey('sk_test_YOUR_SECRET_KEY');

try {
    $paymentIntent = \Stripe\PaymentIntent::create([
        'amount' => intval($total * 100),
        'currency' => 'usd'
    ]);

    echo json_encode(['client_secret' => $paymentIntent->client_secret]);

} catch (\Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}

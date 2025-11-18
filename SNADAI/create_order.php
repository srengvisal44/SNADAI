<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

try {
    require_once('parts/db_config1.php');
    require_once('vendor/autoload.php'); // Stripe

    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (!is_array($data)) throw new Exception('Invalid JSON input.');

    $full_name = trim($data['full_name'] ?? '');
    $shipping_address = trim($data['shipping_address'] ?? '');
    $phone = trim($data['phone'] ?? '');

    if (!$full_name || !$shipping_address || !$phone) throw new Exception('All fields are required.');
    if (empty($_SESSION['cart'])) throw new Exception('Cart is empty.');

    // Calculate total
    $total = 0.0;
    foreach ($_SESSION['cart'] as $item) {
        $total += floatval($item['price']) * intval($item['qty']);
    }

    // Stripe API
    \Stripe\Stripe::setApiKey('sk_test_51RqbolFUsud1M9XMBnCDrG0oEzXha2nENZKfuRdndvaxra7x3JcXwMurNF2lyKnSoW1TpiS5TkTzQUkjIUq5shKP00DFcyLbZJ');
    $paymentIntent = \Stripe\PaymentIntent::create([
        'amount' => intval($total * 100),
        'currency' => 'usd',
        'metadata' => ['customer_name' => $full_name]
    ]);

    // Insert order
    $stmt = $pdo->prepare("INSERT INTO orders (full_name, shipping_address, phone, total, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$full_name, $shipping_address, $phone, $total, 'pending']);
    $order_id = $pdo->lastInsertId();

    // Insert order items
    $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity) VALUES (?, ?, ?, ?, ?)");
    foreach ($_SESSION['cart'] as $item) {
        $stmtItem->execute([
            $order_id,
            intval($item['id']),
            $item['name'],
            floatval($item['price']),
            intval($item['qty'])
        ]);
    }
echo json_encode([
    'client_secret' => $paymentIntent->client_secret,
    'order_id' => $order_id
]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

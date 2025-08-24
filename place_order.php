<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#orderform');
    exit;
}

$name = sanitize($_POST['name'] ?? '');
$phone = sanitize($_POST['phone'] ?? '');
$address = sanitize($_POST['address'] ?? '');
$product_name = sanitize($_POST['product_name'] ?? '');
$quantity = (int) ($_POST['quantity'] ?? 1);
$payment_method = sanitize($_POST['payment_method'] ?? 'COD');

// Basic price map (BDT)
$prices = [
    'অরগ্যানিক মেহেদি কন (১ প্যাক / ৬ পিস)' => 390,
    'মেহেদি পেস্ট (১০০ গ্রাম)' => 220,
    'ব্রাইডাল কিট' => 890
];
$price = $prices[$product_name] ?? 0;
$total = $price * max(1, $quantity);

if (!$name || !$phone || !$address || !$product_name || $total <= 0) {
    header('Location: index.php#orderform');
    exit;
}

try {
    $pdo = db();
    $stmt = $pdo->prepare('INSERT INTO orders (name, phone, address, product_name, quantity, price, total, payment_method, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$name, $phone, $address, $product_name, $quantity, $price, $total, $payment_method, 'Pending']);

    $order_id = $pdo->lastInsertId();
    $created_at = date('Y-m-d H:i:s');

    send_order_email([
        'name' => $name,
        'phone' => $phone,
        'address' => $address,
        'product_name' => $product_name,
        'quantity' => $quantity,
        'price' => $total,
        'order_id' => $order_id,
        'created_at' => $created_at
    ]);

    header('Location: thankyou.php?id=' . urlencode($order_id));
    exit;
} catch (Exception $e) {
    http_response_code(500);
    echo 'Something went wrong: ' . htmlspecialchars($e->getMessage());
}

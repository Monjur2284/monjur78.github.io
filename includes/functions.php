<?php
require_once __DIR__ . '/config.php';

function sanitize($str) {
    return trim(filter_var($str, FILTER_SANITIZE_FULL_SPECIAL_CHARS));
}

function send_order_email($order) {
    // Simple mail() based email (works on many hosting providers)
    $to = NOTIFY_EMAIL;
    if (!$to) return false;

    $subject = 'New COD Order - ' . APP_NAME;
    $message = "New order received:\n\n"
             . "Name: {$order['name']}\n"
             . "Phone: {$order['phone']}\n"
             . "Address: {$order['address']}\n"
             . "Product: {$order['product_name']}\n"
             . "Qty: {$order['quantity']}\n"
             . "Price: {$order['price']}\n"
             . "Payment: Cash on Delivery\n"
             . "Order ID: {$order['order_id']}\n"
             . "Placed at: {$order['created_at']}\n";

    $headers = 'From: ' . (NOTIFY_EMAIL ?: 'no-reply@localhost') . "\r\n" .
               'Reply-To: ' . (NOTIFY_EMAIL ?: 'no-reply@localhost') . "\r\n" .
               'X-Mailer: PHP/' . phpversion();

    // Suppress warnings to avoid leaking server info
    @mail($to, $subject, $message, $headers);
    return true;
}

function format_price($p) {
    return number_format((float)$p, 2);
}
?>

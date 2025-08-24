<?php
// ==== Basic App Config ====
define('APP_NAME', 'Mehendi by Sabah');
define('BASE_URL', ''); // e.g., '/mehendi' if in subfolder

// ==== Database Config ====
define('DB_HOST', 'localhost');
define('DB_NAME', 'mehendi_shop');
define('DB_USER', 'root');
define('DB_PASS', '');

// ==== Email Config ====
// The email address where new order notifications will be sent
define('NOTIFY_EMAIL', 'mehendibysaba02@gmail.com');

// SMTP (optional). If you want to use PHP's mail() keep SMTP_* blank.
// To use SMTP with PHPMailer later, fill these and switch in functions.php
define('SMTP_HOST', '');
define('SMTP_USER', '');
define('SMTP_PASS', '');
define('SMTP_PORT', 587);
?>

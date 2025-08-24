# Mehendi by Sabah — E‑commerce Demo (COD)

A simple, clean PHP + MySQL single‑product store with Cash on Delivery order form, DB save, and email notification.

## Quick Setup

1) Create DB and table
```sql
CREATE DATABASE mehendi_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mehendi_shop;
source sql/schema.sql;
```

2) Configure credentials in `includes/config.php` (DB + NOTIFY_EMAIL).

3) Deploy files to Apache/Nginx + PHP 8.x server. Ensure `pdo_mysql` is enabled.

4) Visit `/index.php`, submit an order, then check `admin/orders.php` to see entries.

### Email
By default we use `mail()`. Many shared hosts support it. If not, set up SMTP and switch to PHPMailer inside `functions.php` (placeholder ready).

### Security Notes
- Prepared statements are used.
- Basic sanitization on inputs.
- For production, add CSRF tokens & basic auth for `/admin`.

### Customize
- Edit texts/colors in `assets/css/style.css` and `index.php`.
- Add more products in the order form select & price map in `place_order.php`.

Enjoy!

<?php
require_once __DIR__ . '/includes/config.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
?>
<!doctype html>
<html lang="bn">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ধন্যবাদ - <?= APP_NAME ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <div class="card p-4 p-md-5 text-center">
          <h1 class="h3 fw-bold">আপনার অর্ডার গ্রহণ করা হয়েছে 🎉</h1>
          <p class="mt-2">আমাদের কাস্টমার কেয়ার খুব শীঘ্রই কল করে কনফার্ম করবে।</p>
          <div class="border rounded-4 p-3 my-3 bg-body-tertiary">
            <strong>অর্ডার আইডি:</strong> #<?= $id ?>
          </div>
          <a href="index.php" class="btn btn-brand">হোমপেজে যান</a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>

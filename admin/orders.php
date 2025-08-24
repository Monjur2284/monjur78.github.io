<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pdo = db();
$orders = $pdo->query('SELECT * FROM orders ORDER BY id DESC')->fetchAll();
?>
<!doctype html>
<html lang="bn">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>অর্ডার লিস্ট - অ্যাডমিন</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <h1 class="h4 mb-3">অর্ডার লিস্ট</h1>
  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>ID</th><th>Name</th><th>Phone</th><th>Product</th><th>Qty</th><th>Total</th><th>Status</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
        <tr>
          <td>#<?= $o['id'] ?></td>
          <td><?= htmlspecialchars($o['name']) ?></td>
          <td><?= htmlspecialchars($o['phone']) ?></td>
          <td><?= htmlspecialchars($o['product_name']) ?></td>
          <td><?= (int)$o['quantity'] ?></td>
          <td>৳ <?= format_price($o['total']) ?></td>
          <td><span class="badge text-bg-info"><?= htmlspecialchars($o['status']) ?></span></td>
          <td>
            <form action="update_status.php" method="post" class="d-flex gap-2">
              <input type="hidden" name="id" value="<?= $o['id'] ?>">
              <select name="status" class="form-select form-select-sm">
                <option <?= $o['status']=='Pending'?'selected':'' ?>>Pending</option>
                <option <?= $o['status']=='Confirmed'?'selected':'' ?>>Confirmed</option>
                <option <?= $o['status']=='Shipped'?'selected':'' ?>>Shipped</option>
                <option <?= $o['status']=='Delivered'?'selected':'' ?>>Delivered</option>
                <option <?= $o['status']=='Canceled'?'selected':'' ?>>Canceled</option>
              </select>
              <button class="btn btn-sm btn-brand text-white">Update</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>

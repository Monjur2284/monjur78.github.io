<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
?>
<!doctype html>
<html lang="bn">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= APP_NAME ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="py-2 text-white" style="background:#0ea5e9;">
  <div class="container d-flex flex-wrap gap-3 justify-content-between small">
    <div><strong>কল করুন:</strong> <a class="text-white text-decoration-underline" href="tel:01797850441">01797850441</a></div>
    <div><strong>ইমেইল:</strong> <a class="text-white text-decoration-underline" href="mailto:mehendibysaba02@gmail.com">mehendibysaba02@gmail.com</a></div>
    <div><span class="badge bg-dark">Cash on Delivery</span></div>
  </div>
</div>

<nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
  <div class="container">
    <a class="navbar-brand" href="./"><?= APP_NAME ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="#features">ফিচার</a></li>
        <li class="nav-item"><a class="nav-link" href="#products">প্রোডাক্ট</a></li>
        <li class="nav-item"><a class="nav-link btn btn-brand text-white px-3 ms-lg-2" href="#orderform">অর্ডার করুন</a></li>
      </ul>
    </div>
  </div>
</nav>

<header class="hero py-5">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-md-6">
        <h1 class="display-5 fw-bold">১০০% হারবাল <span class="text-primary">মেহেদি কন</span></h1>
        <p class="lead mt-3">গাঢ় রঙ, মসৃণ টেক্সচার, স্মাজ-ফ্রি—বিয়ের পার্টি ও ইভেন্টের জন্য পারফেক্ট। ক্যাশ অন ডেলিভারি।</p>
        <a href="#orderform" class="btn btn-brand btn-lg mt-2">এখনই অর্ডার করুন</a>
      </div>
      <div class="col-md-6">
        <img class="img-fluid rounded-4 shadow" src="assets/img/hero.jpg" alt="Mehendi Product">
      </div>
    </div>
  </div>
</header>

<section id="features" class="py-5">
  <div class="container">
    <h2 class="section-title h3 mb-4">কেন নেবেন?</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title">দীর্ঘস্থায়ী রঙ</h5>
            <p class="card-text">প্রিমিয়াম হারবাল ফর্মুলা ৭২ ঘন্টা+ পর্যন্ত গাঢ় রঙ ধরে রাখে।</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title">ত্বক-বন্ধু</h5>
            <p class="card-text">অ্যামোনিয়া/প্যারাবেন মুক্ত। সেনসিটিভ স্কিনে সেফ।</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title">ক্যাশ অন ডেলিভারি</h5>
            <p class="card-text">ঢাকা/আউটসাইড—দেশের যেকোনো জায়গায় হোম ডেলিভারি।</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="products" class="py-5">
  <div class="container">
    <h2 class="section-title h3 mb-4">প্রোডাক্ট</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card h-100">
          <img src="assets/img/product.jpg" class="card-img-top" alt="Mehendi Cone">
          <div class="card-body">
            <h5 class="card-title">অরগ্যানিক মেহেদি কন (১ প্যাক / ৬ পিস)</h5>
            <p class="mb-1">দাম: <strong class="text-primary">৳ ৩৯০</strong></p>
            <p class="text-muted small">ফ্রি হ্যান্ড গ্লাভস + ফ্রি পিন</p>
            <a href="#orderform" class="btn btn-brand w-100">অর্ডার করুন</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100">
          <img src="assets/img/product2.jpg" class="card-img-top" alt="Mehendi Paste">
          <div class="card-body">
            <h5 class="card-title">মেহেদি পেস্ট (১০০ গ্রাম)</h5>
            <p class="mb-1">দাম: <strong class="text-primary">৳ ২২০</strong></p>
            <p class="text-muted small">তাজা ব্লেন্ড – অর্ডার অনুযায়ী প্রস্তুত</p>
            <a href="#orderform" class="btn btn-outline-primary w-100">অর্ডার করুন</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100">
          <img src="assets/img/product3.jpg" class="card-img-top" alt="Mehendi Kit">
          <div class="card-body">
            <h5 class="card-title">ব্রাইডাল কিট</h5>
            <p class="mb-1">দাম: <strong class="text-primary">৳ ৮৯০</strong></p>
            <p class="text-muted small">কন, স্টেনসিল, গ্লাভস, গ্লিটার – সব একসাথে</p>
            <a href="#orderform" class="btn btn-outline-primary w-100">অর্ডার করুন</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="orderform" class="py-5">
  <div class="container">
    <h2 class="section-title h3 mb-3">অর্ডার ফর্ম (ক্যাশ অন ডেলিভারি)</h2>
    <div class="row">
      <div class="col-lg-7">
        <form action="place_order.php" method="post" class="row g-3">
          <div class="col-md-6 form-floating">
            <input type="text" class="form-control" id="name" name="name" placeholder="আপনার নাম" required>
            <label for="name">আপনার নাম</label>
          </div>
          <div class="col-md-6 form-floating">
            <input type="tel" class="form-control" id="phone" name="phone" placeholder="মোবাইল নাম্বার" required pattern="[0-9\+\-\s]{6,}">
            <label for="phone">মোবাইল নাম্বার</label>
          </div>
          <div class="col-12 form-floating">
            <input type="text" class="form-control" id="address" name="address" placeholder="সম্পূর্ণ ঠিকানা" required>
            <label for="address">সম্পূর্ণ ঠিকানা</label>
          </div>
          <div class="col-md-6 form-floating">
            <select class="form-select" id="product_name" name="product_name" required>
              <option value="অরগ্যানিক মেহেদি কন (১ প্যাক / ৬ পিস)" selected>অরগ্যানিক মেহেদি কন (১ প্যাক / ৬ পিস)</option>
              <option value="মেহেদি পেস্ট (১০০ গ্রাম)">মেহেদি পেস্ট (১০০ গ্রাম)</option>
              <option value="ব্রাইডাল কিট">ব্রাইডাল কিট</option>
            </select>
            <label for="product_name">প্রোডাক্ট</label>
          </div>
          <div class="col-md-3 form-floating">
            <input type="number" class="form-control" id="quantity" name="quantity" min="1" value="1" required>
            <label for="quantity">পরিমাণ</label>
          </div>
          <div class="col-md-3 form-floating">
            <select class="form-select" id="payment_method" name="payment_method" required>
              <option value="COD" selected>ক্যাশ অন ডেলিভারি</option>
            </select>
            <label for="payment_method">পেমেন্ট</label>
          </div>
          <div class="col-12">
            <button type="submit" class="btn btn-brand btn-lg w-100">অর্ডার কনফার্ম</button>
          </div>
        </form>
      </div>
      <div class="col-lg-5">
        <div class="p-4 rounded-4 border">
          <h5 class="fw-bold">ডেলিভারি ও পেমেন্ট</h5>
          <ul class="mt-3 mb-0">
            <li>ঢাকার ভিতরে ২৪-৪৮ ঘণ্টা।</li>
            <li>ঢাকার বাইরে ২-৫ দিন।</li>
            <li>*ডেলিভারির সময় ক্যাশ পেমেন্ট।</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<footer class="footer py-4">
  <div class="container d-flex justify-content-between align-items-center">
    <div>&copy; <span id="year"></span> <?= APP_NAME ?> — All rights reserved.</div>
    <div class="small"><a href="tel:01797850441" class="link-light">কল করুন: 01797850441</a> • <a href="mailto:mehendibysaba02@gmail.com" class="link-light">ইমেইল</a></div>
  </div>
</footer>

<div class="toast align-items-center text-white bg-success border-0" role="alert" id="toast" aria-live="assertive" aria-atomic="true">
  <div class="d-flex">
    <div class="toast-body">অর্ডার প্লেস হয়েছে!</div>
    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>

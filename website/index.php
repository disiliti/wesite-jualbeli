<?php
require_once __DIR__ . '/config.php';
$products = $db->query("SELECT * FROM products WHERE stock > 0 ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Toko Digital</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Toko Digital</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="admin.php">Admin</a></li>
      </ul>
    </div>
  </div>
</nav>

<header class="py-5 bg-light">
  <div class="container text-center">
    <h1 class="display-6 fw-semibold">Jual Beli Produk Akun Digital</h1>
    <p class="lead text-muted">Cepat • Aman • Otomatis via OkeConnect</p>
  </div>
</header>

<main class="container my-5">
  <div class="row g-4">
    <?php while ($p = $products->fetch_assoc()): ?>
      <div class="col-12 col-sm-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="assets/images/product.jpg" class="card-img-top" alt="produk">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title mb-1"><?= htmlspecialchars($p['name']) ?></h5>
            <p class="text-muted small flex-grow-1"><?= nl2br(htmlspecialchars($p['description'])) ?></p>
            <div class="d-flex justify-content-between align-items-center">
              <span class="fw-bold">Rp <?= number_format($p['price'],0,',','.') ?></span>
              <button class="btn btn-primary btn-sm" onclick="buyProduct(<?= (int)$p['id'] ?>)">Beli</button>
            </div>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</main>

<footer class="py-4 border-top text-center">
  <div class="container small text-muted">&copy; <?php echo date('Y'); ?> Toko Digital</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>

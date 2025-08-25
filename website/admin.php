<?php
session_start();
require_once __DIR__ . '/config.php';
if (!isset($_SESSION['admin_logged_in'])) {
  header('Location: login.php'); exit;
}

$notice = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $stock = (int)$_POST['stock'];
    $price = (float)$_POST['price'];
    $name = $db->real_escape_string($_POST['name']);
    $desc = $db->real_escape_string($_POST['description']);
    $db->query("UPDATE products SET name='$name', description='$desc', stock=$stock, price=$price WHERE id=$id");
    $notice = "Produk diperbarui.";
  } elseif (isset($_POST['create'])) {
    $name = $db->real_escape_string($_POST['name']);
    $desc = $db->real_escape_string($_POST['description']);
    $stock = (int)$_POST['stock'];
    $price = (float)$_POST['price'];
    $db->query("INSERT INTO products (name, description, price, stock) VALUES ('$name','$desc',$price,$stock)");
    $notice = "Produk ditambahkan.";
  } elseif (isset($_POST['delete'])) {
    $id = (int)$_POST['id'];
    $db->query("DELETE FROM products WHERE id=$id");
    $notice = "Produk dihapus.";
  }
}

$products = $db->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin • Toko Digital</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Toko Digital</a>
    <div class="ms-auto">
      <a class="btn btn-outline-secondary btn-sm" href="index.php">Lihat Toko</a>
      <a class="btn btn-danger btn-sm" href="logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="container my-4">
  <?php if ($notice): ?>
    <div class="alert alert-success"><?= htmlspecialchars($notice) ?></div>
  <?php endif; ?>

  <div class="card mb-4 shadow-sm">
    <div class="card-header fw-semibold">Tambah Produk</div>
    <div class="card-body">
      <form method="post" class="row g-3">
        <div class="col-md-6"><label class="form-label">Nama</label><input name="name" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Harga</label><input name="price" type="number" class="form-control" step="0.01" required></div>
        <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3"></textarea></div>
        <div class="col-md-4"><label class="form-label">Stok</label><input name="stock" type="number" class="form-control" required></div>
        <div class="col-12"><button class="btn btn-primary" name="create" value="1">Simpan</button></div>
      </form>
    </div>
  </div>

  <div class="card shadow-sm">
    <div class="card-header fw-semibold">Daftar Produk</div>
    <div class="card-body table-responsive">
      <table class="table align-middle">
        <thead><tr><th>ID</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php while ($p = $products->fetch_assoc()): ?>
          <tr>
            <td><?= (int)$p['id'] ?></td>
            <td>
              <form method="post" class="row g-2">
                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                <div class="col-12 col-lg-3">
                  <input name="name" class="form-control form-control-sm" value="<?= htmlspecialchars($p['name']) ?>">
                </div>
                <div class="col-12 col-lg-3">
                  <input name="price" type="number" step="0.01" class="form-control form-control-sm" value="<?= htmlspecialchars($p['price']) ?>">
                </div>
                <div class="col-12 col-lg-2">
                  <input name="stock" type="number" class="form-control form-control-sm" value="<?= htmlspecialchars($p['stock']) ?>">
                </div>
                <div class="col-12 col-lg-3">
                  <input name="description" class="form-control form-control-sm" value="<?= htmlspecialchars($p['description']) ?>">
                </div>
                <div class="col-12 col-lg-1 d-flex gap-1">
                  <button class="btn btn-success btn-sm" name="update" value="1">✔</button>
                  <button class="btn btn-outline-danger btn-sm" name="delete" value="1" onclick="return confirm('Hapus produk ini?')">🗑</button>
                </div>
              </form>
            </td>
            <td colspan="3"></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>

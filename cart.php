<?php
session_start();
include 'koneksi.php';

if (isset($_GET['add'])) {
    $id = $_GET['add'];
    if (!isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = 1;
    } else {
        $_SESSION['cart'][$id]++;
    }
    header("Location: cart.php");
    exit;
}

if (isset($_GET['del'])) {
    $id = $_GET['del'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

$jumlah_keranjang = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $jumlah_keranjang += $qty;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Keranjang - Dimsum Spontan</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header>
    <h1>🛒 Keranjang</h1>
    <nav>
      <a href="index.php">Menu</a>
      <a href="cart.php">Keranjang (<?= $jumlah_keranjang ?>)</a>
    </nav>
  </header>

  <main class="cart-wrapper">
  <?php if (!empty($_SESSION['cart'])): ?>
    <?php
      $grandTotal = 0;
      foreach ($_SESSION['cart'] as $id => $qty):
        $m = $conn->query("SELECT * FROM menu WHERE id=$id")->fetch_assoc();
        if (!$m) continue;
        $total = $m['harga'] * $qty;
        $grandTotal += $total;
    ?>
    <div class="cart-card">
      <div class="cart-left">
        <img src="assets/img/<?= htmlspecialchars($m['gambar']) ?>" alt="<?= htmlspecialchars($m['nama']) ?>">
        <div class="cart-info">
          <h2><?= htmlspecialchars($m['nama']) ?></h2>
          <div class="qty-control" data-id="<?= $id ?>">
            <button class="btn-qty" onclick="updateQty(<?= $id ?>, -1)">−</button>
            <input type="text" value="<?= $qty ?>" readonly>
            <button class="btn-qty" onclick="updateQty(<?= $id ?>, 1)">+</button>
          </div>
          <p>Harga: Rp <?= number_format($m['harga'], 0, ",", ".") ?></p>
          <p>Total: Rp <?= number_format($total, 0, ",", ".") ?></p>
        </div>
      </div>
      <div class="cart-right">
        <a href="?del=<?= $id ?>" class="btn btn-danger">Hapus</a>
      </div>
    </div>
    <?php endforeach; ?>

    <div class="cart-summary">
      <h3>Grand Total: <span>Rp <?= number_format($grandTotal, 0, ",", ".") ?></span></h3>
      <a href="checkout.php" class="checkout-btn">Lanjut Checkout</a>
    </div>

  <?php else: ?>
    <div class="empty-cart">
      <img src="assets/img/keranjang_kosong.jpg" alt="Keranjang Kosong">
      <h2>Keranjang Kamu Masih Kosong</h2>
      <p>Yuk tambah menu dimsum favoritmu!</p>
      <a href="index.php" class="btn-back">Kembali ke Menu</a>
    </div>
  <?php endif; ?>
  </main>

  <script>
  function updateQty(id, delta) {
    fetch('update_cart.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: id=${id}&delta=${delta}
    })
    .then(res => res.text())
    .then(text => {
      try {
        const data = JSON.parse(text);
        if (data.success) {
          location.reload();
        } else {
          alert('Gagal memperbarui jumlah.');
        }
      } catch (e) {
        alert('Terjadi kesalahan: ' + text);
      }
    })
    .catch(err => console.error('Fetch error:', err));
  }
  </script>
</body>
</html>
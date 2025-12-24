<?php
session_start();
include 'koneksi.php';

// Ambil data menu dari database
$makanan = $conn->query("SELECT * FROM menu WHERE kategori='Makanan'");
$minuman = $conn->query("SELECT * FROM menu WHERE kategori='Minuman'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dimsum Spontan</title>
  <style>
    body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: url('assets/img/bg.jpg') no-repeat center center fixed;
  background-size: cover;
}

    header {
      background: #b22222;
      color: white;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header h1 {
      margin: 0;
      font-size: 28px;
      font-weight: 900;
      text-transform: uppercase;
    }
    header nav a {
      color: white;
      margin-left: 15px;
      text-decoration: none;
      font-weight: bold;
    }
    header nav a:hover { text-decoration: underline; }

    main {
      display: flex;
      min-height: calc(100vh - 70px);
    }

    .sidebar {
      width: 200px;
      background: #fff;
      padding: 20px;
      border-right: 2px solid #ddd;
    }
    .sidebar button {
      display: block;
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: none;
      border-radius: 8px;
      background: #b22222;
      color: white;
      cursor: pointer;
      text-align: left;
      font-size: 16px;
      font-weight: bold;
      transition: 0.3s;
    }
    .sidebar button:hover,
    .sidebar button.active { background: #8b0000; }

    .content {
      flex: 1;
      padding: 30px;
      overflow-y: auto;
    }
    .tab-content {
      display: none;
    }
    .tab-content.active {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 25px;
    }

    .menu-item {
      background: #b22222;
      border-radius: 15px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      padding: 15px;
      text-align: center;
      color: white;
      transition: transform 0.2s;
    }
    .menu-item:hover { transform: scale(1.05); }
    .menu-item img {
      width: 100%;
      height: 160px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 10px;
    }
    .menu-item h3 {
      margin: 5px 0;
      font-size: 18px;
      font-weight: bold;
    }
    .menu-item p {
      font-size: 14px;
      margin: 5px 0 10px;
      min-height: 40px;
    }
    .menu-item span {
      display: block;
      font-weight: bold;
      font-size: 16px;
      margin: 8px 0;
    }
    .btn {
      display: inline-block;
      padding: 8px 14px;
      background: white;
      color: #b22222;
      border-radius: 8px;
      font-weight: bold;
      text-decoration: none;
      transition: 0.3s;
    }
    .btn:hover { background: #f1f1f1; }
  </style>

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <header>
    <h1>SPONTAN!!!</h1>
    <nav>
      <a href="index.php">Menu</a>
      <a href="cart.php">Keranjang (<?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>)</a>
    </nav>
  </header>

  <main>
    <div class="sidebar">
      <button class="tab-btn active" data-target="makanan">🍜 Makanan</button>
      <button class="tab-btn" data-target="minuman">🥤 Minuman</button>
    </div>

    <div class="content">
      <!-- Makanan -->
      <div id="makanan" class="tab-content active">
        <?php while($row = $makanan->fetch_assoc()): ?>
          <div class="menu-item">
            <img src="assets/img/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama']) ?>">
            <h3><?= htmlspecialchars($row['nama']) ?></h3>
            <p><?= htmlspecialchars($row['deskripsi']) ?></p>
            <span>Rp <?= number_format($row['harga'], 0, ",", ".") ?></span>

            <?php if ($row['stok'] > 0): ?>
              <a href="cart.php?add=<?= $row['id'] ?>" class="btn">Tambah ke Keranjang</a>
            <?php else: ?>
              <button class="btn" style="background:#ccc; color:#666; cursor:pointer;" onclick="stokHabis()">Stok Habis</button>
            <?php endif; ?>
          </div>
        <?php endwhile; ?>
      </div>

      <!-- Minuman -->
      <div id="minuman" class="tab-content">
        <?php while($row = $minuman->fetch_assoc()): ?>
          <div class="menu-item">
            <img src="assets/img/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama']) ?>">
            <h3><?= htmlspecialchars($row['nama']) ?></h3>
            <p><?= htmlspecialchars($row['deskripsi']) ?></p>
            <span>Rp <?= number_format($row['harga'], 0, ",", ".") ?></span>

            <?php if ($row['stok'] > 0): ?>
              <a href="cart.php?add=<?= $row['id'] ?>" class="btn">Tambah ke Keranjang</a>
            <?php else: ?>
              <button class="btn" style="background:#ccc; color:#666; cursor:pointer;" onclick="stokHabis()">Stok Habis</button>
            <?php endif; ?>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
  </main>

  <script>
    // Ganti tab Makanan/Minuman
    const buttons = document.querySelectorAll(".tab-btn");
    const contents = document.querySelectorAll(".tab-content");
    buttons.forEach(btn => {
      btn.addEventListener("click", () => {
        buttons.forEach(b => b.classList.remove("active"));
        contents.forEach(c => c.classList.remove("active"));
        btn.classList.add("active");
        document.getElementById(btn.dataset.target).classList.add("active");
      });
    });

    // Popup stok habis
    function stokHabis() {
      Swal.fire({
        icon: 'error',
        title: 'Stok Habis!',
        text: 'Maaf, produk ini sedang tidak tersedia 😢',
        confirmButtonText: 'OK'
      });
    }
  </script>
</body>
</html>
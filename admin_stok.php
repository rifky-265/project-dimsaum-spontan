<?php
include 'koneksi.php';

// === Proses update stok ===
if (isset($_POST['update_stok'])) {
    $id = (int)$_POST['id'];
    $stok = (int)$_POST['stok'];
    $conn->query("UPDATE menu SET stok = $stok WHERE id = $id");
    header("Location: admin_stok.php");
    exit;
}

// === Data menu & stok habis ===
$menu = $conn->query("SELECT * FROM menu ORDER BY kategori, nama");
$stok_habis = $conn->query("SELECT * FROM menu WHERE stok <= 0");
$cek_stok = $conn->query("SELECT COUNT(*) AS jml FROM menu WHERE stok <= 0")->fetch_assoc();
$jml_stok_habis = $cek_stok['jml'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin Stok - Dimsum Spontan</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body { font-family: Arial; margin: 0; padding: 0; background: #fafafa; }
    header {
      background: #b22222; color: white; padding: 15px 20px;
      display: flex; justify-content: space-between; align-items: center;
    }
    header h1 { margin: 0; font-size: 26px; }
    nav a {
      color: white; text-decoration: none; margin-left: 10px; font-weight: bold;
    }
    nav a:hover { text-decoration: underline; }

    main { padding: 20px; }

    .stok-box {
      background: #ffeaea; border: 1px solid #ffb0b0;
      padding: 15px; border-radius: 8px; margin-bottom: 25px;
    }

    table {
      width: 100%; border-collapse: collapse; margin-top: 10px;
      background: white; border-radius: 8px; overflow: hidden;
    }
    th, td {
      border: 1px solid #ddd; padding: 10px; text-align: center;
    }
    th { background: #b22222; color: white; }

    input[type=number] { width: 70px; padding: 4px; text-align: center; }
    button {
      background: #b22222; color: white; border: none;
      padding: 5px 10px; border-radius: 4px; cursor: pointer;
    }
    button:hover { background: #8b0000; }

    .note {
      background: #fff6d1; border: 1px solid #ffe9a6; color: #7a5f00;
      padding: 10px; border-radius: 6px; margin-bottom: 20px;
    }
  </style>
</head>
<body>
  <header>
    <h1>📦 Manajemen Stok Dimsum Spontan 
      <?php if ($jml_stok_habis > 0): ?>
        <span style="background:red; color:white; padding:4px 8px; border-radius:6px; font-size:14px;">
          <?= $jml_stok_habis ?> stok habis
        </span>
      <?php endif; ?>
    </h1>
    <nav>
      <a href="admin.php">📋 Pesanan</a>
      <a href="admin_stok.php">📦 Stok Menu</a>
    </nav>
  </header>

  <main>
    <!-- 🚨 Daftar Produk Stok Habis -->
    <section class="stok-box">
      <h2>🚨 Stok Habis</h2>
      <?php if ($stok_habis->num_rows > 0): ?>
        <ul>
          <?php while($m = $stok_habis->fetch_assoc()): ?>
            <li><strong><?= htmlspecialchars($m['nama']) ?></strong> (Rp <?= number_format($m['harga'],0,",",".") ?>)</li>
          <?php endwhile; ?>
        </ul>
      <?php else: ?>
        <p>Tidak ada produk yang stoknya habis 🎉</p>
      <?php endif; ?>
    </section>

    <!-- 📋 Tabel Manajemen Stok -->
    <section>
      <h2>🛠 Atur Stok Menu</h2>
      <div class="note">Isi angka stok baru dan klik <strong>Simpan</strong> untuk memperbarui.</div>

      <table>
        <tr>
          <th>ID</th>
          <th>Nama</th>
          <th>Kategori</th>
          <th>Harga</th>
          <th>Stok</th>
          <th>Aksi</th>
        </tr>
        <?php while($row = $menu->fetch_assoc()): ?>
          <tr style="<?= $row['stok'] <= 0 ? 'background:#ffeaea;' : '' ?>">
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['kategori']) ?></td>
            <td>Rp <?= number_format($row['harga'],0,",",".") ?></td>
            <td>
              <form method="post" style="display:inline;">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <input type="number" name="stok" value="<?= $row['stok'] ?>" min="0">
                <button type="submit" name="update_stok">Simpan</button>
              </form>
            </td>
            <td>
              <?php if ($row['stok'] > 0): ?>
                <form method="post" style="display:inline;">
                  <input type="hidden" name="id" value="<?= $row['id'] ?>">
                  <input type="hidden" name="stok" value="0">
                  <button type="submit" name="update_stok" style="background:#999;">Habisin</button>
                </form>
              <?php else: ?>
                <span style="color:gray;">Stok 0</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      </table>
    </section>
  </main>
</body>
</html>
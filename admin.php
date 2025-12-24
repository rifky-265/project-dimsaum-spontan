<?php
include 'koneksi.php';

// === Cek menu yang stoknya habis ===
$stok_habis = $conn->query("SELECT nama FROM menu WHERE stok <= 0");
$daftar_habis = [];
while ($s = $stok_habis->fetch_assoc()) {
    $daftar_habis[] = $s['nama'];
}

// === Filter status pesanan ===
$filter = isset($_GET['status']) ? $_GET['status'] : '';
$sql = "SELECT * FROM pesanan";
if ($filter) $sql .= " WHERE status='$filter'";
$sql .= " ORDER BY created_at DESC";
$orders = $conn->query($sql);

// === Ubah status pesanan ===
if (isset($_GET['proses'])) {
    $id = $_GET['proses'];
    $conn->query("UPDATE pesanan SET status='Diproses' WHERE id=$id");
    header("Location: admin.php");
    exit;
}
if (isset($_GET['selesai'])) {
    $id = $_GET['selesai'];
    $conn->query("UPDATE pesanan SET status='Selesai' WHERE id=$id");
    header("Location: admin.php");
    exit;
}

// === Hapus pesanan ===
if (isset($_GET['hapus'])) {
    $hapus_id = intval($_GET['hapus']);
    // Hapus dulu detailnya
    $conn->query("DELETE FROM detail_pesanan WHERE pesanan_id = $hapus_id");
    $conn->query("DELETE FROM pesanan WHERE id = $hapus_id");
    echo "<script>
      alert('Pesanan berhasil dihapus!');
      window.location='admin.php';
    </script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin - Dimsum Spontan</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <meta http-equiv="refresh" content="10">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #fff8f8;
      margin: 0;
    }
    header {
      background: #b22222;
      color: white;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }
    header h1 {
      margin: 0;
    }
    .filter-nav {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
    }
    .filter-nav a {
      color: white;
      text-decoration: none;
      font-weight: bold;
    }
    .filter-nav a:hover {
      text-decoration: underline;
    }
    .pesanan-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 15px;
      padding: 20px;
    }
    .order-card {
      background: white;
      border-radius: 10px;
      padding: 15px;
      box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    }
    .order-card h3 {
      margin: 0 0 8px;
      color: #b22222;
    }
    .order-card ul {
      padding-left: 20px;
    }
    .btn {
      display: inline-block;
      background: #b22222;
      color: white;
      text-decoration: none;
      padding: 6px 12px;
      border-radius: 5px;
      margin-top: 5px;
    }
    .btn.success { background: #4CAF50; }
    .btn.print {
      background: #4CAF50;
      margin-left: 5px;
    }
    .btn.print:hover {
      background: #45a049;
    }
    .btn.danger {
      background: #e74c3c;
      color: white;
      padding: 6px 12px;
      border-radius: 5px;
      margin-left: 5px;
      text-decoration: none;
    }
    .btn.danger:hover { background: #c0392b; }
    .status.pending, .status.diproses, .status.selesai {
      color: white;
      font-weight: bold;
    }
    .no-order {
      text-align: center;
      margin-top: 40px;
      color: #666;
    }
  </style>
</head>
<body>
  <header>
    <h1>📋 Daftar Pesanan</h1>
    <nav class="filter-nav">
      <a href="admin.php">Semua</a>
      <a href="admin.php?status=Pending">Pending</a>
      <a href="admin.php?status=Diproses">Diproses</a>
      <a href="admin.php?status=Selesai">Selesai</a>
      <a href="laporan.php">📊 Laporan Penjualan</a>
    </nav>
  </header>

  <main>
    <?php if (!empty($daftar_habis)): ?>
      <div style="background:#ffdddd; border:1px solid #ff5555; padding:10px; border-radius:8px; margin:20px;">
        <strong>⚠ Stok Habis:</strong> <?= implode(", ", $daftar_habis) ?>
      </div>
    <?php endif; ?>

    <?php if ($orders->num_rows > 0): ?>
      <div class="pesanan-container">
        <?php while($row = $orders->fetch_assoc()): ?>
          <div class="order-card">
            <h3>Pesanan #<?= $row['id'] ?> | Meja <?= $row['meja'] ?></h3>
            <?php
              $hariIndo = [
                'Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa',
                'Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'
              ];
              $hari = $hariIndo[date('l', strtotime($row['created_at']))];
              $tanggal = date('d/m/Y', strtotime($row['created_at']));
              $tglLengkap = "$hari, $tanggal";
            ?>
            <p><strong>Tanggal Pesanan:</strong> <?= $tglLengkap ?></p>
            <p><strong>Total:</strong> Rp <?= number_format($row['total'],0,",",".") ?></p>
            <p><strong>Status:</strong> <span class="status <?= strtolower($row['status']) ?>"><?= $row['status'] ?></span></p>

            <div class="order-actions">
              <?php if ($row['status']=='Pending'): ?>
                <a href="?proses=<?= $row['id'] ?>" class="btn">Proses</a>
              <?php elseif ($row['status']=='Diproses'): ?>
                <a href="?selesai=<?= $row['id'] ?>" class="btn success">Selesai</a>
              <?php endif; ?>
              <a href="nota.php?meja=<?= $row['meja'] ?>" target="_blank" class="btn print">🖨 Cetak Nota</a>
              <a href="#" class="btn danger" onclick="hapusPesanan(<?= $row['id'] ?>)">🗑 Hapus</a>
            </div>

            <h4>Detail Item:</h4>
            <ul>
              <?php
                $detail = $conn->query("SELECT d.qty, m.nama FROM detail_pesanan d 
                  JOIN menu m ON d.menu_id=m.id 
                  WHERE d.pesanan_id=".$row['id']);
                while($d = $detail->fetch_assoc()):
              ?>
                <li><?= $d['qty'] ?>x <?= $d['nama'] ?></li>
              <?php endwhile; ?>
            </ul>
          </div>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <p class="no-order">Belum ada pesanan.</p>
    <?php endif; ?>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
  function hapusPesanan(id) {
    Swal.fire({
      title: 'Yakin mau hapus pesanan ini?',
      text: "Data pesanan akan dihapus permanen!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Ya, hapus',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = 'admin.php?hapus=' + id;
      }
    });
  }
  </script>
</body>
</html>

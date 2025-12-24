<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    echo "<p>Keranjang kosong. <a href='index.php'>Kembali ke Menu</a></p>";
    exit;
}

$qr_image = "assets/img/qris.jpg";
$total = 0;

foreach ($_SESSION['cart'] as $id => $qty) {
    $result = $conn->query("SELECT harga FROM menu WHERE id='$id'");
    if ($result && $row = $result->fetch_assoc()) {
        $total += $row['harga'] * $qty;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $meja = $_POST['meja'];
    $metode_pembayaran = $_POST['metode_pembayaran'];

    $stok_kurang = false;
    $pesan_error = "";

    foreach ($_SESSION['cart'] as $id => $qty) {
        $result = $conn->query("SELECT nama, stok FROM menu WHERE id='$id'");
        if ($result && $row = $result->fetch_assoc()) {
            if ($qty > $row['stok']) {
                $stok_kurang = true;
                $pesan_error .= "❌ Stok tidak mencukupi untuk menu <b>{$row['nama']}</b> (tersisa {$row['stok']})<br>";
            }
        }
    }

    if ($stok_kurang) {
        echo "<div style='padding:20px; background:#ffe6e6; color:#b30000; border-radius:10px; text-align:center; font-family:Poppins;'>
                <h3>Pesanan Gagal!</h3>
                $pesan_error
                <br><a href='cart.php' style='color:#e74c3c; text-decoration:none; font-weight:bold;'>Kembali ke Keranjang</a>
              </div>";
        exit;
    }

    $conn->query("INSERT INTO pesanan (meja, total, metode_pembayaran, status, created_at)
                  VALUES ('$meja', '$total', '$metode_pembayaran', 'Pending', NOW())");

    $pesanan_id = $conn->insert_id;

    foreach ($_SESSION['cart'] as $id => $qty) {
        $result = $conn->query("SELECT harga, stok FROM menu WHERE id='$id'");
        if ($result && $row = $result->fetch_assoc()) {
            $harga = $row['harga'];
            $stok_baru = max(0, $row['stok'] - $qty);

            $conn->query("INSERT INTO detail_pesanan (pesanan_id, menu_id, qty, harga)
                          VALUES ('$pesanan_id', '$id', '$qty', '$harga')");

            $conn->query("UPDATE menu SET stok = $stok_baru WHERE id = $id");
        }
    }

    unset($_SESSION['cart']);
    $metode = $metode_pembayaran;
} else {
    $metode = "";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pembayaran</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: url('assets/img/bg2.png') repeat;
        background-size: 180px;
        padding: 30px;
        margin: 0;
        display: flex;
        justify-content: center;
    }

    .container {
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(6px);
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(231, 76, 60, 0.25);
        width: 400px;
        overflow: hidden;
        animation: fadeIn 0.4s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .header {
        background-color: #ff4d4d;
        color: white;
        padding: 18px;
        text-align: center;
        font-size: 1.3rem;
        font-weight: bold;
    }

    .body {
        padding: 25px 30px;
        text-align: center;
    }

    label {
        display: block;
        text-align: left;
        font-size: 14px;
        margin-top: 18px;
        margin-bottom: 6px;
        font-weight: bold;
        color: #333;
    }

    .input-meja,
    .select-metode {
        width: 100%;
        padding: 12px;
        border-radius: 10px;
        border: 1.8px solid #ff4d4d;
        font-size: 14px;
        outline: none;
        transition: 0.2s;
        background: #fff;
    }

    .input-meja:focus,
    .select-metode:focus {
        border-color: #d63031;
        box-shadow: 0 0 6px rgba(255, 77, 77, 0.3);
    }

    .btn-bayar {
        width: 100%;
        background: #ff4d4d;
        color: white;
        padding: 12px;
        border: none;
        border-radius: 10px;
        margin-top: 20px;
        cursor: pointer;
        font-weight: bold;
        font-size: 15px;
        transition: 0.2s;
    }

    .btn-bayar:hover {
        background: #e84141;
        transform: scale(1.03);
    }

    .qris-img {
        margin-top: 20px;
        background: white;
        padding: 12px;
        border-radius: 12px;
        border: 2px solid #ff4d4d;
        display: inline-block;
        box-shadow: 0 4px 12px rgba(255, 77, 77, 0.25);
    }

    .qris-img img {
        width: 230px;
        border-radius: 10px;
    }

    .footer {
        margin-top: 10px;
        font-size: 13px;
        color: #666;
    }

    .back-link {
        display: block;
        margin-top: 18px;
        text-decoration: none;
        color: #e84141;
        font-weight: 500;
    }

    .back-link:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>

<div class="container">
    <div class="header">Pembayaran</div>
    <div class="body">

        <p><b>Total Pembayaran:</b> Rp <?= number_format($total, 0, ',', '.') ?></p>

        <?php if (empty($metode)) : ?>
        <form method="POST">

            <label>Nomor Meja:</label>
            <input type="text" name="meja" required class="input-meja" placeholder="Masukkan nomor meja">

            <label>Pilih Metode Pembayaran:</label>
            <select name="metode_pembayaran" class="select-metode" required>
                <option value="">-- Pilih Metode --</option>
                <option value="QRIS">QRIS</option>
                <option value="Tunai">Tunai</option>
            </select>

            <button type="submit" class="btn-bayar">Lanjutkan</button>
        </form>

        <?php elseif ($metode == "QRIS") : ?>
            <p><b>Metode:</b> QRIS</p>
            <p>Silakan scan QR berikut untuk pembayaran:</p>

            <div class="qris-img">
                <img src="<?= $qr_image ?>" alt="QRIS">
            </div>

            <div class="footer">Setelah membayar, tunjukkan bukti ke kasir.</div>

        <?php else : ?>
            <p><b>Metode:</b> Tunai</p>
            <p>Silakan lakukan pembayaran langsung ke kasir.</p>
        <?php endif; ?>

        <a href="index.php" class="back-link">← Kembali ke Menu</a>

    </div>
</div>

</body>
</html>

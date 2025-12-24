<?php
include 'koneksi.php';

// === DOWNLOAD KE EXCEL TANPA COMPOSER ===
if (isset($_GET['download']) && $_GET['download'] == 'excel') {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Laporan_Penjualan_" . date('d-m-Y') . ".xls");

    echo "<table border='1'>";
    echo "<tr>
            <th>No</th>
            <th>No Pesanan</th>
            <th>Menu Dipesan</th>
            <th>Total Item</th>
            <th>Total Penjualan</th>
            <th>Metode Pembayaran</th>
          </tr>";

    $query = "
        SELECT 
            p.id AS no_pesanan,
            GROUP_CONCAT(m.nama SEPARATOR ', ') AS menu_dipesan,
            SUM(d.qty) AS total_qty,
            SUM(d.qty * m.harga) AS total_penjualan,
            p.metode_pembayaran
        FROM detail_pesanan d
        JOIN menu m ON d.menu_id = m.id
        JOIN pesanan p ON d.pesanan_id = p.id
        WHERE DATE(p.created_at) = CURDATE() AND p.status='Selesai'
        GROUP BY p.id, p.metode_pembayaran
        ORDER BY p.id ASC
    ";

    $result = $conn->query($query);
    $no = 1;
    $total_hari_ini = 0;

    if ($result->num_rows > 0) {
        while ($r = $result->fetch_assoc()) {
            $metode = ($r['metode_pembayaran'] == 'QRIS') ? 'QRIS' : 'Tunai';
            echo "<tr>
                    <td>{$no}</td>
                    <td>{$r['no_pesanan']}</td>
                    <td>{$r['menu_dipesan']}</td>
                    <td>{$r['total_qty']}</td>
                    <td>Rp " . number_format($r['total_penjualan'], 0, ',', '.') . "</td>
                    <td>{$metode}</td>
                  </tr>";
            $no++;
            $total_hari_ini += $r['total_penjualan'];
        }
        echo "<tr style='font-weight:bold; background:#f1f1f1'>
                <td colspan='4' style='text-align:right;'>Total Penjualan Hari Ini</td>
                <td>Rp " . number_format($total_hari_ini, 0, ',', '.') . "</td>
                <td></td>
              </tr>";
    } else {
        echo "<tr><td colspan='6'>Belum ada penjualan hari ini</td></tr>";
    }

    echo "</table>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - Dimsum Spontan</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #fafafa;
            margin: 40px;
        }
        h2 {
            color: #b22222;
            margin-bottom: 10px;
        }
        .tanggal {
            color: #555;
            margin-bottom: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #eee;
            padding: 10px 12px;
            text-align: left;
        }
        th {
            background: #b22222;
            color: #fff;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        tr:hover {
            background: #fff4f4;
        }
        .total {
            font-weight: bold;
            background: #fff3cd;
        }
        .btn-container {
            text-align: right;
            margin-top: 20px;
        }
        .btn {
            display: inline-block;
            padding: 10px 16px;
            background: #b22222;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-left: 8px;
            transition: 0.2s;
        }
        .btn:hover {
            background: #8b1a1a;
        }
    </style>
</head>
<body>

<h2>Laporan Penjualan Hari Ini</h2>
<p class="tanggal"><?php echo date('l, d F Y'); ?></p>

<table>
    <tr>
        <th>No</th>
        <th>No Pesanan</th>
        <th>Menu Dipesan</th>
        <th>Total Item</th>
        <th>Total Penjualan</th>
        <th>Metode Pembayaran</th>
    </tr>

    <?php
    $query = "
        SELECT 
            p.id AS no_pesanan,
            GROUP_CONCAT(m.nama SEPARATOR ', ') AS menu_dipesan,
            SUM(d.qty) AS total_qty,
            SUM(d.qty * m.harga) AS total_penjualan,
            p.metode_pembayaran
        FROM detail_pesanan d
        JOIN menu m ON d.menu_id = m.id
        JOIN pesanan p ON d.pesanan_id = p.id
        WHERE DATE(p.created_at) = CURDATE() AND p.status='Selesai'
        GROUP BY p.id, p.metode_pembayaran
        ORDER BY p.id ASC
    ";
    $result = $conn->query($query);
    $no = 1;
    $total_hari_ini = 0;

    if ($result->num_rows > 0) {
        while ($r = $result->fetch_assoc()) {
            $metode = ($r['metode_pembayaran'] == 'QRIS') ? 'QRIS' : 'Tunai';
            echo "<tr>
                    <td>{$no}</td>
                    <td>{$r['no_pesanan']}</td>
                    <td>{$r['menu_dipesan']}</td>
                    <td>{$r['total_qty']}</td>
                    <td>Rp " . number_format($r['total_penjualan'], 0, ',', '.') . "</td>
                    <td>{$metode}</td>
                  </tr>";
            $no++;
            $total_hari_ini += $r['total_penjualan'];
        }
        echo "<tr class='total'>
                <td colspan='4' style='text-align:right;'>Total Penjualan Hari Ini</td>
                <td>Rp " . number_format($total_hari_ini, 0, ',', '.') . "</td>
                <td></td>
              </tr>";
    } else {
        echo "<tr><td colspan='6'>Belum ada penjualan hari ini</td></tr>";
    }
    ?>
</table>

<div class="btn-container">
    <a href="admin.php" class="btn">⬅ Kembali</a>
    <a href="laporan.php?download=excel" class="btn">📊simpan laporan</a>
</div>

</body>
</html>

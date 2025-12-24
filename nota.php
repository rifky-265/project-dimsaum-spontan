<?php
include 'koneksi.php';

if (!isset($_GET['meja'])) {
    echo "<p>⚠️ Nomor meja tidak ditemukan.</p>";
    exit;
}

$meja = $_GET['meja'];

$stmt = $conn->prepare("SELECT * FROM pesanan WHERE meja = ? ORDER BY id DESC LIMIT 1");
$stmt->bind_param("s", $meja);
$stmt->execute();
$pesanan = $stmt->get_result()->fetch_assoc();

if (!$pesanan) {
    echo "<p>⚠️ Belum ada pesanan untuk meja <strong>$meja</strong>.</p>";
    exit;
}

$id_pesanan = $pesanan['id'];

$stmt2 = $conn->prepare("SELECT d.qty, m.nama, m.harga FROM detail_pesanan d 
                         JOIN menu m ON d.menu_id = m.id 
                         WHERE d.pesanan_id = ?");
$stmt2->bind_param("i", $id_pesanan);
$stmt2->execute();
$detail = $stmt2->get_result();

$hariIndo = [
    'Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa',
    'Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'
];
$bulanIndo = [
    1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
    7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
];

$time = strtotime($pesanan['created_at']);
$hari = $hariIndo[date('l', $time)];
$tanggal = date('d', $time);
$bulan = $bulanIndo[(int)date('m', $time)];
$tahun = date('Y', $time);
$jam = date('H:i', $time);
$tglLengkap = "$hari, $tanggal $bulan $tahun $jam";
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Nota Meja <?= $meja; ?></title>
<style>
body {
    font-family: 'Courier New', monospace;
    font-size: 13px;
    width: 280px;
    margin: 0 auto;
    color: #000;
}
h2 {
    text-align: center;
    margin-bottom: 5px;
}
.center {
    text-align: center;
}
.right {
    text-align: right;
}
hr {
    border: 1px dashed #000;
    margin: 5px 0;
}
table {
    width: 100%;
    border-collapse: collapse;
}
td {
    vertical-align: top;
}
.footer {
    text-align: center;
    margin-top: 10px;
    font-size: 12px;
}
.btn-print {
    display: block;
    margin: 15px auto;
    background: #ff4747;
    color: #fff;
    border: none;
    padding: 8px 15px;
    border-radius: 5px;
    cursor: pointer;
}
@media print {
    .btn-print {
        display: none;
    }
}
</style>
</head>
<body>

<h2>Dimsum Spontan</h2>
<div class="center">Jl. raya selatan No.38, jakarta selatan</div>
<div class="center">Telp: 0895-1619-3506</div>
<hr>

Tanggal: <?= $tglLengkap; ?><br>
Nomor Meja: <?= $meja; ?><br>
<hr>

<table>
<?php
$total_semua = 0;
if ($detail->num_rows == 0) {
    echo "<tr><td>Belum ada item di pesanan ini.</td></tr>";
} else {
    while ($d = $detail->fetch_assoc()) {
        $subtotal = $d['harga'] * $d['qty'];
        $total_semua += $subtotal;
        echo "
        <tr>
            <td colspan='2'>{$d['nama']} x{$d['qty']}</td>
            <td class='right'>Rp " . number_format($subtotal, 0, ',', '.') . "</td>
        </tr>";
    }
}
?>
</table>

<hr>
<table>
<tr>
    <td><strong>Total Bayar</strong></td>
    <td class="right"><strong>Rp <?= number_format($total_semua, 0, ',', '.'); ?></strong></td>
</tr>
</table>
<hr>

<div class="footer">
    Terima Kasih<br>
    selamat menikmati<br>
    <strong>Dimsum Spontan</strong><br>
    ***  ***
</div>

<button onclick="window.print()" class="btn-print">🧾 Cetak Nota</button>

</body>
</html>

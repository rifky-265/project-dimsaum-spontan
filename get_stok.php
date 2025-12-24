<?php
include 'koneksi.php';
header('Content-Type: application/json');

$data = [];
$result = $conn->query("SELECT id, stok FROM menu");
while ($row = $result->fetch_assoc()) {
    $data[$row['id']] = $row['stok'];
}

echo json_encode($data);
?>
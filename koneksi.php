<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "dimsum_spontan";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>

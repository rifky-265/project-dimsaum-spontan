<?php
session_start();
if (isset($_POST['id'], $_POST['delta'])) {
    $id = (int)$_POST['id'];
    $delta = (int)$_POST['delta'];

    if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id] += $delta;

    if ($_SESSION['cart'][$id] < 1) {
    unset($_SESSION['cart'][$id]);
    }
    }

    echo json_encode(['success' => true]);
    exit;
}


<?php
require __DIR__ . '/../app/bootstrap.php';

if (!isset($_POST['product_id'])) {
    header('Location: ' . BASE_URL . '/products.php');
    exit;
}

$productId = (int)$_POST['product_id'];
$color     = $_POST['color'] ?? null;
$size      = $_POST['size'] ?? null;

// Warenkorb anlegen, wenn noch nicht vorhanden
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Falls Produkt schon existiert → Menge erhöhen
if (isset($_SESSION['cart'][$productId])) {
    $_SESSION['cart'][$productId]['quantity']++;
} else {
    $_SESSION['cart'][$productId] = [
        'quantity' => 1,
        'color'    => $color,
        'size'     => $size
    ];
}

// Weiterleitung in den Warenkorb
header('Location: ' . BASE_URL . '/warenkorb.php');
exit;
?>
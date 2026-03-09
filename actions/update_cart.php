<?php
$root = dirname(__DIR__);   // von /actions hoch ins Projekt-Root

require __DIR__ . '/../app/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/warenkorb.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];

// Erwartet: item_qty[ID] => qty
$itemQty = $_POST['item_qty'] ?? [];

// Optional, falls du Farbe/Größe pro Produkt brauchst
$itemColor = $_POST['item_color'] ?? [];
$itemSize  = $_POST['item_size'] ?? [];

// Warenkorb aktualisieren
foreach ($itemQty as $id => $qty) {
    $id = (int)$id;
    $qty = (int)$qty;

    if ($id <= 0) continue;

    // Menge validieren
    if ($qty < 1) $qty = 1;

    // Wenn Produkt noch nicht im Cart ist: anlegen
    if (!isset($cart[$id])) {
        $cart[$id] = [
            'quantity' => $qty,
            'color' => $itemColor[$id] ?? null,
            'size'  => $itemSize[$id] ?? null,
        ];
    } else {
        $cart[$id]['quantity'] = $qty;

        // Farbe/Größe nur überschreiben, wenn mitgesendet (damit nichts „verschwindet“)
        if (array_key_exists($id, $itemColor)) $cart[$id]['color'] = $itemColor[$id] ?: null;
        if (array_key_exists($id, $itemSize))  $cart[$id]['size']  = $itemSize[$id] ?: null;
    }
}

$_SESSION['cart'] = $cart;

// Wohin soll es danach gehen?
$action = $_POST['action'] ?? 'update';

if ($action === 'checkout') {
    header('Location: ' . BASE_URL . '/checkout.php');
} else {
    header('Location: ' . BASE_URL . '/warenkorb.php');
}
exit;

<?php

$root = dirname(__DIR__, 2);   // von /actions hoch ins Projekt-Root

require __DIR__ . '/../../app/bootstrap.php';

file_put_contents(
  __DIR__ . '/_debug_kat_status.log',
  date('c') . " HIT\n" . json_encode($_POST) . "\n\n",
  FILE_APPEND
);
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? null) !== 'admin') {
    header('Location: "' . BASE_URL . '/login.php');
    exit;
}

$db = db();

$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($orderId <= 0) { echo "Ungültige Bestell-ID."; exit; }

$newStatus = trim($_POST['bestellstatus'] ?? '');
$allowed = ['open','paid','shipped','cancelled','returned'];

if (!in_array($newStatus, $allowed, true)) {
    echo "Ungültiger Status.";
    exit;
}

$stmt = $db->prepare("UPDATE orders SET order_status = :s WHERE order_id = :id");
$stmt->bindValue(':s', $newStatus, SQLITE3_TEXT);
$stmt->bindValue(':id', $orderId, SQLITE3_INTEGER);
$stmt->execute();

// Header mit BASE_URL
header("Location: " . BASE_URL . "/admin/admin_bestellungdetails.php?id=" . $orderId . "#status");
exit;
?>
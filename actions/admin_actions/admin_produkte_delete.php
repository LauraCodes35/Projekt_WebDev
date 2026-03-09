<?php
$root = dirname(__DIR__, 2);   // von /actions hoch ins Projekt-Root

require __DIR__ . '/../../app/bootstrap.php';


if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? null) !== 'admin') {
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/admin/admin_produkte.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: ' . BASE_URL . '/admin/admin_produkte.php');
    exit;
}

$db = db();

$stmt = $db->prepare("DELETE FROM products WHERE id = :id");
$stmt->bindValue(':id', $id, SQLITE3_INTEGER);
$stmt->execute();

header('Location: ' . BASE_URL . '/admin/admin_produkte.php');
exit;
?>
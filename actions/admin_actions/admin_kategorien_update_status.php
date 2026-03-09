<?php

$root = dirname(__DIR__, 2);   // von /actions hoch ins Projekt-Root

require __DIR__ . '/../../app/bootstrap.php';


if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? null) !== 'admin') {
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/admin/admin_kategorien.php');
    exit;
}

$categoryId = (int)($_POST['category_id'] ?? 0);
$newStatus = trim($_POST['category_status'] ?? '');

if ($categoryId <= 0) {
    header('Location: ' . BASE_URL . '/admin/admin_kategorien.php');
    exit;
}

$allowed = ['active', 'inactive'];
if (!in_array($newStatus, $allowed, true)) {
    header('Location: ' . BASE_URL . '/admin/admin_kategorien.php');
    exit;
}

$db = db();


$stmt = $db->prepare("UPDATE categories SET category_status = :s, updated_at = datetime('now') WHERE category_id = :id");
$stmt->bindValue(':s', $newStatus, SQLITE3_TEXT);
$stmt->bindValue(':id', $categoryId, SQLITE3_INTEGER);
$stmt->execute();

header('Location: ' . BASE_URL . '/admin/admin_kategorien.php');
exit;
?>
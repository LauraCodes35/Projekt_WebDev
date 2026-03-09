<?php
$root = dirname(__DIR__, 2);   // von /actions hoch ins Projekt-Root

require __DIR__ . '/../../app/bootstrap.php';


if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? null) !== 'admin') {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/admin/admin_kategorien.php');
    exit;
}

$categoryId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($categoryId <= 0) {
    header('Location: ' . BASE_URL . '/admin/admin_kategorien.php');
    exit;
}

$db = db();


// 1) Hat die Kategorie Unterkategorien?
$stmt = $db->prepare("SELECT COUNT(*) AS cnt FROM categories WHERE parent_id = :id");
$stmt->bindValue(':id', $categoryId, SQLITE3_INTEGER);
$cnt = (int)($stmt->execute()->fetchArray(SQLITE3_ASSOC)['cnt'] ?? 0);

if ($cnt > 0) {
    // MVP: nicht löschen, einfach zurück (du könntest auch eine Meldung per GET-Param machen)
    header('Location: ' . BASE_URL . '/admin/admin_kategorien.php');
    exit;
}

// 2) Löschen
$stmt = $db->prepare("DELETE FROM categories WHERE category_id = :id");
$stmt->bindValue(':id', $categoryId, SQLITE3_INTEGER);
$stmt->execute();

header('Location: ' . BASE_URL . '/admin/admin_kategorien.php');
exit;
?>
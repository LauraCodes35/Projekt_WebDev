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

function clean($s) { return trim((string)$s); }

// Produkt laden (für bestehendes Bild)
$stmt = $db->prepare("SELECT image_url FROM products WHERE id = :id LIMIT 1");
$stmt->bindValue(':id', $id, SQLITE3_INTEGER);
$existing = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
if (!$existing) {
    header('Location: ' . BASE_URL . '/admin/admin_produkte.php');
    exit;
}
$currentImage = $existing['image_url'] ?? null;

// Input
$name = clean($_POST['produkt_name'] ?? '');
$categoryId = (int)($_POST['kategorie_id'] ?? 0);
$price = (float)($_POST['preis'] ?? 0);
$stock = (int)($_POST['bestand'] ?? 0);
$status = clean($_POST['status'] ?? 'inactive');
$desc = clean($_POST['beschreibung'] ?? '');
$special = clean($_POST['special_status'] ?? '');
if ($special === '') $special = null;

$allowedStatus = ['active','inactive'];
$allowedSpecial = [null,'new arrival','bestseller','almost sold out'];

if ($name === '' || $categoryId <= 0 || $price < 0 || $stock < 0 || !in_array($status, $allowedStatus, true) || !in_array($special, $allowedSpecial, true)) {
    header('Location: ' . BASE_URL . '/admin/admin_produktdetails.php?id=' . $id);
    exit;
}

// Bild optional neu speichern (sonst altes behalten)
$imageUrl = $currentImage;
if (!empty($_FILES['bild']['name']) && is_uploaded_file($_FILES['bild']['tmp_name'])) {

    $uploadDir = __DIR__ . '/assets/img/uploads';
    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0775, true);
    }

    $ext = strtolower(pathinfo($_FILES['bild']['name'], PATHINFO_EXTENSION));
    $allowedExt = ['jpg','jpeg','png','webp'];
    if (in_array($ext, $allowedExt, true)) {
        $fileName = 'p_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $target = $uploadDir . '/' . $fileName;

        if (move_uploaded_file($_FILES['bild']['tmp_name'], $target)) {
            $imageUrl = __DIR__ . '/assets/img/uploads/' . $fileName;
        }
    }
}

$stmt = $db->prepare("
    UPDATE products SET
        category_id = :cat,
        name = :name,
        price = :price,
        description = :descr,
        status = :status,
        special_status = :special,
        updated_at = datetime('now'),
        image_url = :img,
        stock_quantity = :stock
    WHERE id = :id
");

$stmt->bindValue(':cat', $categoryId, SQLITE3_INTEGER);
$stmt->bindValue(':name', $name, SQLITE3_TEXT);
$stmt->bindValue(':price', $price, SQLITE3_FLOAT);
$stmt->bindValue(':descr', $desc, SQLITE3_TEXT);
$stmt->bindValue(':status', $status, SQLITE3_TEXT);

if ($special === null) $stmt->bindValue(':special', null, SQLITE3_NULL);
else $stmt->bindValue(':special', $special, SQLITE3_TEXT);

if ($imageUrl === null) $stmt->bindValue(':img', null, SQLITE3_NULL);
else $stmt->bindValue(':img', $imageUrl, SQLITE3_TEXT);

$stmt->bindValue(':stock', $stock, SQLITE3_INTEGER);
$stmt->bindValue(':id', $id, SQLITE3_INTEGER);

$stmt->execute();

header('Location: ' . BASE_URL . '/admin/admin_produktdetails.php?id=' . $id);
exit;
?>
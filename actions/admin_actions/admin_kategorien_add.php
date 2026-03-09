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

$db = db();


// (Optional, aber gut) FK erzwingen
$db->exec("PRAGMA foreign_keys = ON");

$name = trim($_POST['category_name'] ?? '');
$parentIdRaw = (int)($_POST['parent_id'] ?? 0);
$parentId = ($parentIdRaw > 0) ? $parentIdRaw : null;

if ($name === '') {
    // MVP: einfach zurück
    header('Location: ' . BASE_URL . '/admin/admin_kategorien.php');
    exit;
}

/*
  category_number / category_status:
  - Wenn du category_number zwingend brauchst: hier generieren und mitspeichern.
  - Wenn category_status Pflicht ist: Default setzen.
  Da du nur die Spalten genannt hast, nicht die Constraints, halte ich es minimal.
*/

// Beispiel-Defaults (falls du sie brauchst, sonst rausnehmen):
$categoryNumber = 'CAT-' . date('Ymd-His');   // simpel & eindeutig genug fürs MVP
$categoryStatus = 'active';

try {
    // Versuch 1: Insert mit category_number + category_status + timestamps
    // Wenn deine Tabelle manche Spalten nicht hat oder NULL erlaubt, passt du hier 1x an.
    $stmt = $db->prepare("
        INSERT INTO categories (parent_id, name, category_number, category_status, created_at, updated_at)
        VALUES (:parent_id, :name, :cat_no, :status, datetime('now'), datetime('now'))
    ");

    if ($parentId === null) {
        $stmt->bindValue(':parent_id', null, SQLITE3_NULL);
    } else {
        $stmt->bindValue(':parent_id', $parentId, SQLITE3_INTEGER);
    }

    $stmt->bindValue(':name', $name, SQLITE3_TEXT);
    $stmt->bindValue(':cat_no', $categoryNumber, SQLITE3_TEXT);
    $stmt->bindValue(':status', $categoryStatus, SQLITE3_TEXT);

    $stmt->execute();

} catch (Throwable $e) {
    // Fallback, falls du z.B. category_number/status/timestamps nicht in der Tabelle hast
    // oder anders heißen:
    $stmt = $db->prepare("
        INSERT INTO categories (parent_id, name)
        VALUES (:parent_id, :name)
    ");

    if ($parentId === null) {
        $stmt->bindValue(':parent_id', null, SQLITE3_NULL);
    } else {
        $stmt->bindValue(':parent_id', $parentId, SQLITE3_INTEGER);
    }

    $stmt->bindValue(':name', $name, SQLITE3_TEXT);
    $stmt->execute();
}

header('Location: ' . BASE_URL . '/admin/admin_kategorien.php');
exit;

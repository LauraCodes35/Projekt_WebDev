<?php
declare(strict_types=1);

// absolute Pfade (Server)
define('BASE_PATH', dirname(__DIR__)); // Projektroot
define('DB_PATH', BASE_PATH . '/db/shop_db.db');

// BASE_URL automatisch aus BASE_PATH und DOCUMENT_ROOT ableiten
$docRoot  = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
$basePath = str_replace('\\', '/', realpath(BASE_PATH));

$baseUrl = '';
if ($docRoot !== '' && $basePath !== '' && str_starts_with($basePath, $docRoot)) {
    $baseUrl = substr($basePath, strlen($docRoot));
}
define('BASE_URL', rtrim($baseUrl, '/'));
?>
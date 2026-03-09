<?php
require __DIR__ . '/../app/bootstrap.php';
session_destroy();

// Optional: komplette Session-Cookies löschen
setcookie(session_name(), '', time() - 3600, '/');

header('Location: ' . BASE_URL . '/login.php?loggedout=1');
exit;
?>
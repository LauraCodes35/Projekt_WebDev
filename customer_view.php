<?php
require __DIR__ . '/app/bootstrap.php';

// Schutz: Nur eingeloggt erreichbar
if (!isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "/login.php");
    exit;
}

$name = htmlspecialchars($_SESSION['name']);
$email = htmlspecialchars($_SESSION['email']);
$page = "shop";
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<main class="px-4 py-10 space-y-16 flex flex-col items-center">
    <!-- Begrüßung: Name oder E-Mail als Alternative -->
    <h1 class="text-3xl mb-6"> Hallo, <?php echo ($name ? $name : $email); ?>!</h1>


    <div class="space-y-4 flex flex-col items-center justify-center">
        <a href="<?= BASE_URL ?>/warenkorb.php" class="block text-lg">Warenkorb ansehen</a>
        <a href="<?= BASE_URL ?>/actions/logout.php" class="block text-lg underline text-red-600">Logout</a>
        <a href="<?= BASE_URL ?>/index.php" class="block text-lg underline">Zur Startseite</a>
    </div>
</main>
</body>
</html>

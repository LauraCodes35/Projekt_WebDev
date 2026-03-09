<?php
$root = dirname(__DIR__);   // von /admin hoch ins Projekt-Root

require __DIR__ . '/../app/bootstrap.php';
// Zugriffsschutz
require_admin(); 

$page = "admin";
$bodyDataPage = "admin";
require $root . '/includes/head.php';
require $root . '/includes/header.php';

?>
<main>
    <section class="flex-grow max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <h1 class="text-3xl font-bold mb-8 text-center">Admin Dashboard</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            <a href="admin_produkte.php"
               class="block bg-white shadow-sm hover:shadow-md rounded-xl p-6 text-center transition">
                <h2 class="text-xl font-semibold mb-2">Produkte</h2>
                <p class="text-gray-600 text-sm">Verwalten, bearbeiten und anlegen.</p>
            </a>

            <a href="admin_kategorien.php"
               class="block bg-white shadow-sm hover:shadow-md rounded-xl p-6 text-center transition">
                <h2 class="text-xl font-semibold mb-2">Kategorien</h2>
                <p class="text-gray-600 text-sm">Neue Kategorien anlegen oder löschen.</p>
            </a>

            <a href="admin_bestellungen.php"
               class="block bg-white shadow-sm hover:shadow-md rounded-xl p-6 text-center transition">
                <h2 class="text-xl font-semibold mb-2">Bestellungen</h2>
                <p class="text-gray-600 text-sm">Status ändern und Details einsehen.</p>
            </a>

            <a href="admin_kunden.php"
               class="block bg-white shadow-sm hover:shadow-md rounded-xl p-6 text-center transition">
                <h2 class="text-xl font-semibold mb-2">Kunden</h2>
                <p class="text-gray-600 text-sm">Einsehen der Kundenkonten.</p>
            </a>

        </div>

        <p class="text-gray-700 text-center mt-10">
            Bei Unklarheiten wenden Sie sich an Ihren direkten Vorgesetzten.
        </p>

    </section>
</main>

<!-- Link zum JavaScript mit BASE_URL -->
<script src="<?php echo BASE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
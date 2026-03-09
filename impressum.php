<?php
require __DIR__ . '/app/bootstrap.php';
$page = "shop";
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<main class="flex flex-grow px-4 py-10 space-y-16">
    <div class="max-w-3xl mx-auto">
   <h1 class="text-2xl font-semibold mb-4">Impressum (Demo)</h1>
        <p></p>
    <p>Dies ist ein nicht-produktiver Onlineshop, entwickelt als Hochschulprojekt. Alle Angaben dienen ausschließlich
    der Demonstration/als Platzhalter und besitzen keinen rechtlichen Charakter.</p>
        <p></p>
    <h2 class="text-xl font-semibold mt-6 mb-2">Angaben gemäß § 5 DDG</h2>
    <p>Maxi Musterknabe<br>
    Musterfirma Musterkunde<br>
    Musterweg 123 <br>
    98765 Vorzeigestadt</p>
    <p></p>
    <h2 class="text-xl font-semibold mt-6 mb-2">Kontakt</h2>
    <p>E-Mail: mustermann@musterfirma.com</p>
    <p></p>
    <h2 class="text-xl font-semibold mt-6 mb-2">Haftungsausschluss</h2>
    <p>Dieses Projekt dient ausschließlich der Veranschaulichung und generiert keine realen Verträge oder
    Geschäftsabläufe. Für Inhalte wird keine Haftung übernommen.</p>
    <p></p>
    <p class="mt-6 italic">Stand: Demo-Version, Zeitpunkt der Abgabe</p>
    <p></p>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
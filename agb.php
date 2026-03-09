<?php
require __DIR__ . '/app/bootstrap.php';
$page = "shop";
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<main class="flex flex-grow px-4 py-10 space-y-16"> 
    <div class="flex flex-col max-w-3xl mx-auto">
    <h1 class="text-2xl font-semibold mb-4">Allgemeine Geschäftsbedingungen</h1>

    <p>Diese Seite ist Teil eines nicht-produktiven Hochschulprojekts und dient ausschließlich der Demonstration
    eines einfachen Onlineshops. Es werden keine realen Waren verkauft und keine rechtlich verbindlichen Kaufverträge
    geschlossen.</p>

    <h2 class="text-xl font-semibold mt-6 mb-2">Kein Vertragsverhältnis</h2>
    <p>Alle dargestellten Produkte und Abläufe dienen ausschließlich zu Studienzwecken. Bestellungen werden
    nicht ausgeführt und sind rechtlich nicht bindend.</p>

    <h2 class="text-xl font-semibold mt-6 mb-2">Keine realen Zahlungen</h2>
    <p>Die Zahlung wird im MVP simuliert. Es werden keine echten Zahlungsdaten erhoben, gespeichert oder
    weitergeleitet.</p>

    <h2 class="text-xl font-semibold mt-6 mb-2">Haftungsausschluss</h2>
    <p>Da das System ausschließlich zu Lehrzwecken entwickelt wurde und nicht zur Nutzung bestimmt ist, wird keine Haftung übernommen.</p>

    <p class="mt-6 italic">Stand: Demo-Version, Zeitpunkt der Abgabe</p>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
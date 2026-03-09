<?php
require __DIR__ . '/app/bootstrap.php';
$page = "shop";
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<main class="px-4 py-10 space-y-16">
     <div class="max-w-3xl mx-auto">
    <h1 class="text-2xl font-semibold mb-4">Datenschutzerklärung (Demo)</h1>
    <p></p>
    <p>Dieser Onlineshop ist ein nicht-produktives Hochschulprojekt. Alle erhobenen Daten dienen ausschließlich der
    Demonstration eines MVP und haben keinen Bezug zu echten Personen. Es findet keine Weitergabe an Dritte statt.</p>
    <p></p>
    <h2 class="text-xl font-semibold mt-6 mb-2">1. Art der verarbeiteten Daten</h2>
    <p>Im Rahmen des MVP werden nur technisch notwendige Informationen verarbeitet, z. B. Logindaten zu
    Demonstrationszwecken, Artikel im Warenkorb sowie Bestellinformationen innerhalb einer lokalen
    Testdatenbank. Hierfür werden ausschließlich fiktive Daten verwendet.</p>
    <p></p>
    <h2 class="text-xl font-semibold mt-6 mb-2">2. Zweck der Verarbeitung</h2>
    <p>Alle Daten werden ausschließlich genutzt, um die Funktionsweise eines Onlineshops im Rahmen eines
    Hochschulprojekts zu demonstrieren.</p>
    <p></p>
    <h2 class="text-xl font-semibold mt-6 mb-2">3. Sessions & Cookies</h2>
    <p>Diese Website verwendet technisch notwendige Session-Cookies, die für den Betrieb des Onlineshops erforderlich sind.
    Sie dienen unter anderem der Speicherung des Warenkorbs sowie der Aufrechterhaltung des Login-Status.</p>
    <p>Die verwendeten Session-Cookies werden nach Beendigung der Sitzung automatisch gelöscht.
    Es werden keine Tracking- oder Marketing-Cookies eingesetzt.</p>
    <p></p>
    <h2 class="text-xl font-semibold mt-6 mb-2">4. Keine Weitergabe an Dritte</h2>
    <p>Es findet keine Übermittlung von Daten an externe Dienstleister statt. Die Zahlungsabwicklung im MVP ist
    ausschließlich simuliert.</p>
    <p></p>
    <h2 class="text-xl font-semibold mt-6 mb-2">5. Löschung der Daten</h2>
    <p>Alle Daten können jederzeit gelöscht oder anonymisiert werden. Da das System nicht produktiv ist, erfolgt
    keine längerfristige Speicherung.</p>
    <p></p>
    <h2 class="text-xl font-semibold mt-6 mb-2">6. Verantwortlicher</h2>
    <p>Dieses MVP wurde im Rahmen eines Hochschulprojekts entwickelt und dient ausschließlich Lehr-/Lernzwecken. In diesem Rahmen verantwortlich ist der Entwickler.</p>
    <p></p>
    <p class="mt-6 italic">Stand: Demo-Version, Zeitpunkt der Abgabe</p>
    <p></p>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

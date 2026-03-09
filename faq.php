<?php
require __DIR__ . '/app/bootstrap.php';
$page = "shop";
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<main class="px-4 py-10 space-y-16">
    <div class="flex flex-col max-w-3xl mx-auto">
    <h1 class="text-2xl font-semibold mb-4">Häufige Fragen (FAQ)</h1>

    <h2 class="text-lg font-semibold mt-4">Wie funktioniert der Bestellvorgang?</h2>
    <p>Dieser Onlineshop ist ein MVP-Demoprojekt. Der Bestellvorgang simuliert nur den typischen Ablauf eines
    Shops, eine echte Bestellung ist nicht möglich.</p>
    <p></p>
    <h2 class="text-lg font-semibold mt-4">Welche Zahlungsarten werden unterstützt?</h2>
    <p>Es findet keine echte Zahlungsabwicklung statt. Die Zahlung wird ausschließlich simuliert und dient der
    Demonstration eines vollständigen Bestellprozesses im Rahmen des MVP/der Prüfungsleistung.</p>
    <p></p>
    <h2 class="text-lg font-semibold mt-4">Kann ich Produkte zurückgeben?</h2>
    <p>Nein. Dieser Shop dient nur der Demonstration. Es werden keine realen Waren versendet.</p>
    <p></p>
    <h2 class="text-lg font-semibold mt-4">Wie erreiche ich den Support?</h2>
    <p>Da es sich um ein Projekt für Lern- und Demozwecke handelt, existiert kein echter Support.</p>
    <p></p>
    </div>
    <div class="flex justify-center mb-6 mt-16"> 
    <h1 class="text-2xl font-semibold mb-4">Antwort nicht gefunden?</h1>
    </div>
    <div class="flex justify-center my-6"> 
        <a class="bg-gray-600 text-white text-2xl hover: text-3xl p-6 rounded-lg shadow hover:bg-gray-800 transition transform hover:scale-105">Kontaktieren Sie uns</a>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
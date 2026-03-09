<?php
$root = dirname(__DIR__);   // von /actions hoch ins Projekt-Root

require __DIR__ . '/../app/bootstrap.php';
// Zugriffsschutz
require_admin();

$page = "admin";
$bodyDataPage = "admin";

require $root . '/includes/head.php';
require $root . '/includes/header.php';
$db = db();

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function moneyEUR($amount){ return number_format((float)$amount, 2, ',', '.') . ' €'; }
function formatDate($createdAt){
    if (!$createdAt) return '-';
    $ts = strtotime($createdAt);
    return $ts ? date('d.m.Y H:i', $ts) : $createdAt;
}

$bestell_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($bestell_id <= 0) { echo "Ungültige Bestell-ID."; exit; }

// ORDER + USER
$stmt = $db->prepare("
    SELECT o.*, 
           u.first_name, u.last_name, u.email AS user_email
    FROM orders o
    LEFT JOIN users u ON u.user_id = o.customer_id
    WHERE o.order_id = :id
    LIMIT 1
");
$stmt->bindValue(':id', $bestell_id, SQLITE3_INTEGER);
$order = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
if (!$order) { echo "Bestellung nicht gefunden."; exit; }

$datum = formatDate($order['created_at'] ?? null);
$status = $order['order_status'] ?? 'open';

// Adresse (eine)
$stmt = $db->prepare("SELECT * FROM order_addresses WHERE order_id = :id LIMIT 1");
$stmt->bindValue(':id', $bestell_id, SQLITE3_INTEGER);
$addr = $stmt->execute()->fetchArray(SQLITE3_ASSOC);

$kunde_name = 'Gast';
$kunde_email = '';

if (!empty($addr['first_name']) || !empty($addr['last_name'])) {
    $kunde_name = trim(($addr['first_name'] ?? '') . ' ' . ($addr['last_name'] ?? ''));
    $kunde_email = $addr['email'] ?? '';
} elseif (!empty($order['first_name']) || !empty($order['last_name'])) {
    $kunde_name = trim(($order['first_name'] ?? '') . ' ' . ($order['last_name'] ?? ''));
    $kunde_email = $order['user_email'] ?? '';
} else {
    $kunde_name = 'Gast';
    $kunde_email = $addr['email'] ?? ($order['user_email'] ?? '');
}

$lieferadresse = '';
if ($addr) {
    $lieferadresse = trim(
        ($addr['street'] ?? '') . "\n" .
        trim(($addr['zip'] ?? '') . ' ' . ($addr['city'] ?? '')) . "\n" .
        ($addr['country'] ?? '')
    );
}

// ITEMS + PRODUCT
$stmt = $db->prepare("
    SELECT oi.quantity, oi.price_per_unit,
           p.name AS product_name
    FROM order_items oi
    LEFT JOIN products p ON p.id = oi.product_id
    WHERE oi.order_id = :id
    ORDER BY oi.order_item_id ASC
");
$stmt->bindValue(':id', $bestell_id, SQLITE3_INTEGER);
$res = $stmt->execute();

$positionen = [];
$zwischensumme_val = 0.0;

while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
    $qty = (int)($row['quantity'] ?? 0);
    $ppu = (float)($row['price_per_unit'] ?? 0);
    $sum = $qty * $ppu;
    $zwischensumme_val += $sum;

    $positionen[] = [
        'produkt' => $row['product_name'] ?? 'Unbekanntes Produkt',
        'menge'   => $qty,
        'preis'   => $ppu,
        'summe'   => $sum,
    ];
}

// Versand im MVP fix 0
$versand_val = 0.0;

// Gesamt: order_amount als Quelle der Wahrheit (oder berechnete Summe)
$gesamtbetrag_val = (float)($order['order_amount'] ?? ($zwischensumme_val + $versand_val));

// Für Anzeige
$zwischensumme = moneyEUR($zwischensumme_val);
$versand = moneyEUR($versand_val);
$gesamtbetrag = moneyEUR($gesamtbetrag_val);

// Rechnungsadresse im MVP mit Lieferadresse befüllen
$rechnungsadresse = $lieferadresse; 
?>
<main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Titel -->
    <h1 class="text-3xl font-bold mb-10 text-center">
        Bestellung #<?php echo h($order['order_number'] ?? ('#' . $bestell_id)); ?>
    </h1>

    <!-- BESTELLKOPF -->
    <section class="bg-white shadow rounded-lg p-6 mb-10">

        <h2 class="text-xl font-semibold mb-4">Bestellübersicht</h2>

        <div class="space-y-2 text-gray-700 text-sm">

            <p><span class="font-medium">Bestellung vom:</span>
                <?php echo $datum ?? ''; ?>
            </p>

            <p><span class="font-medium">Kunde:</span>
                <?php echo $kunde_name ?? ''; ?> (<?php echo $kunde_email ?? ''; ?>)
            </p>

        </div>
    </section>

    <!-- ADRESSEN -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">

        <!-- Lieferadresse -->
        <section class="bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-4">Lieferadresse</h2>
            <p class="text-sm text-gray-700">
                <?php echo nl2br($lieferadresse ?? ''); ?>
            </p>
        </section>

        <!-- Rechnungsadresse -->
        <section class="bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-4">Rechnungsadresse</h2>
            <p class="text-sm text-gray-700">
                <?php echo nl2br($rechnungsadresse ?? ''); ?>
            </p>
        </section>

    </div>

    <!-- BESTELLPOSITIONEN -->
    <section class="bg-white shadow rounded-lg p-6 mb-10">

        <h2 class="text-xl font-semibold mb-4">Bestellpositionen</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="py-3 px-4">Produkt</th>
                        <th class="py-3 px-4">Menge</th>
                        <th class="py-3 px-4">Preis</th>
                        <th class="py-3 px-4">Summe</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($positionen)): ?>
                        <tr class="border-t">
                            <td class="py-3 px-4 text-gray-500" colspan="4">Keine Positionen gefunden.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($positionen as $pos): ?>
                            <tr class="border-t">
                                <td class="py-3 px-4"><?php echo h($pos['produkt']); ?></td>
                                <td class="py-3 px-4"><?php echo (int)$pos['menge']; ?></td>
                                <td class="py-3 px-4"><?php echo moneyEUR($pos['preis']); ?></td>
                                <td class="py-3 px-4"><?php echo moneyEUR($pos['summe']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </section>

    <!-- SUMMEN -->
    <section class="bg-white shadow rounded-lg p-6 mb-10">

        <h2 class="text-xl font-semibold mb-4">Gesamt</h2>

        <div class="text-sm text-gray-700 space-y-2">
            <p><span class="font-medium">Zwischensumme:</span> <?php echo $zwischensumme ?? ''; ?> €</p>
            <p><span class="font-medium">Versand:</span> <?php echo $versand ?? ''; ?> €</p>
            <p class="text-lg font-semibold mt-3">
                <span class="">Gesamtbetrag:</span> <?php echo $gesamtbetrag ?? ''; ?> €
            </p>
        </div>

    </section>

    <!-- STATUS ÄNDERN -->
    <section id="status" class="bg-white shadow rounded-lg p-6 mb-12">
        <h2 class="text-xl font-semibold mb-6">Bestellstatus bearbeiten</h2>

          <form action="<?= BASE_URL ?>/actions/admin_actions/admin_bestellung_update_status.php?id=<?= $bestell_id ?>" method="post" class="space-y-4">

            <label for="bestellstatus" class="block font-medium">Status auswählen:</label>
                <select id="bestellstatus" name="bestellstatus"  class="w-full border rounded px-3 py-2 text-sm" required>
                    <option value="open"      <?php if(($status ?? '')=='open') echo 'selected'; ?>>offen</option>
                    <option value="paid"      <?php if(($status ?? '')=='paid') echo 'selected'; ?>>bezahlt</option>
                    <option value="shipped"   <?php if(($status ?? '')=='shipped') echo 'selected'; ?>>versendet</option>
                    <option value="returned"  <?php if(($status ?? '')=='returned') echo 'selected'; ?>>retour</option>
                    <option value="cancelled" <?php if(($status ?? '')=='cancelled') echo 'selected'; ?>>storniert</option>
                </select>
            <button type="submit"   class="bg-gray-800 text-white px-5 py-2 rounded hover:bg-gray-700 transition">
                Speichern
            </button>
        </form>
    </section>
    <!-- ZURÜCK -->
    <div class="text-right">
        <a href="admin_bestellungen.php"
           class="px-5 py-2 border rounded hover:bg-gray-100 transition">
            Zurück zur Übersicht
        </a>
    </div>

</main>

<!-- Link zum JavaScript -->
<script src="<?php echo BASE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
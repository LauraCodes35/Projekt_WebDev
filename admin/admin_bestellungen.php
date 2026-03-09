<?php
$root = dirname(__DIR__);   // von /actions hoch ins Projekt-Root

require __DIR__ . '/../app/bootstrap.php';

// Zugriffsschutz
require_admin();

// DB verbinden
$db = db();
$page = "admin";
$bodyDataPage = "admin";

require $root . '/includes/head.php';
require $root . '/includes/header.php';
// Orders + Userdaten (falls customer_id gesetzt)
// COALESCE: nimmt den ersten nicht-NULL Wert
$sql = "
    SELECT
        o.order_id,
        o.order_number,
        o.order_amount,
        o.order_status,
        o.created_at,
        o.customer_id,
        COALESCE(
            NULLIF(TRIM(COALESCE(u.first_name, '') || ' ' || COALESCE(u.last_name, '')), ''),
            u.email,
            'Gast'
        ) AS customer_display
    FROM orders o
    LEFT JOIN users u ON u.user_id = o.customer_id
    ORDER BY o.created_at DESC, o.order_id DESC
";

$result = $db->query($sql);

// Status-Badges (Tailwind Klassen)
function statusBadge(string $status): array {
    switch ($status) {
        case 'open':
            return ['Offen', 'bg-yellow-200 text-yellow-800'];
        case 'paid':
            return ['Bezahlt', 'bg-green-200 text-green-800'];
        case 'shipped':
            return ['Versendet', 'bg-blue-200 text-blue-800'];
        case 'cancelled':
            return ['Storniert', 'bg-red-200 text-red-800'];
        case 'returned':
            return ['Retour', 'bg-gray-200 text-gray-800'];
        default:
            return [htmlspecialchars($status), 'bg-gray-200 text-gray-800'];
    }
}

function formatDate(?string $createdAt): string {
    if (!$createdAt) return '-';
    $ts = strtotime($createdAt);
    if ($ts === false) return htmlspecialchars($createdAt);
    return date('d.m.Y H:i', $ts);
}

function moneyEUR($amount): string {
    // Float-Probleme sauber “anzeigen”: immer 2 Nachkommastellen
    return number_format((float)$amount, 2, ',', '.') . ' €';
}
?>

<main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="admin.php"  class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-800 transition">← Zur Übersicht</a>


    <h1 class="text-3xl font-bold mb-10 text-center">Bestellungen verwalten</h1>

    <div class="bg-white shadow rounded-lg overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="py-3 px-4">Bestellnummer</th>
                        <th class="py-3 px-4">Kunde</th>
                        <th class="py-3 px-4">Datum</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aktionen</th>
                    </tr>
                </thead>

                <tbody id="order-table-body">
                <?php
                    $hasRows = false;

                    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
                        $hasRows = true;

                        $orderId = (int)$row['order_id'];
                        $customer = htmlspecialchars($row['customer_display'] ?? 'Gast');
                        $date = formatDate($row['created_at'] ?? null);

                        [$statusLabel, $statusClass] = statusBadge((string)($row['order_status'] ?? ''));

                        // Wenn du lieber order_number als Parameter nutzt, ändere hier:
                        // $param = urlencode($row['order_number']);
                        $detailsUrl = "admin_bestellungdetails.php?id=" . urlencode((string)$orderId);
                        $statusUrl  = $detailsUrl . "#status";
                ?>
                    <tr class="border-t">
                        <td class="py-3 px-4">
                            <div class="text-sm text-gray-500">
                                <?php echo htmlspecialchars($row['order_number'] ?? ''); ?>
                            </div>
                            
                        </td>

                        <td class="py-3 px-4"><?php echo $customer; ?></td>
                        <td class="py-3 px-4"><?php echo $date; ?></td>

                        <td class="py-3 px-4">
                            <span class="px-2 py-1 text-sm rounded <?php echo $statusClass; ?>">
                                <?php echo htmlspecialchars($statusLabel); ?>
                            </span>
                        </td>

                        <td class="py-3 px-4 text-right">
                            <div class="flex flex-col sm:flex-row justify-end gap-2">
                                <a href="<?php echo $detailsUrl; ?>"
                                   class="px-3 py-1 text-sm bg-gray-200 rounded hover:bg-gray-300 transition text-center">
                                    Ansehen
                                </a>

                                <a href="<?php echo $statusUrl; ?>"
                                   class="px-3 py-1 text-sm bg-gray-800 text-white rounded hover:bg-gray-700 transition text-center">
                                    Status
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php } ?>

                <?php if (!$hasRows): ?>
                    <tr class="border-t">
                        <td class="py-6 px-4 text-center text-gray-500" colspan="5">
                            Keine Bestellungen vorhanden.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</main>

<!-- Link zum JavaScript -->
<script src="<?php echo BASE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
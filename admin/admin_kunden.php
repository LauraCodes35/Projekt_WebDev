<?php
$root = dirname(__DIR__);   // von /admin hoch ins Projekt-Root

require __DIR__ . '/../app/bootstrap.php';
// Zugriffsschutz
require_admin();
// DB verbinden
$db = db();

$page = "admin";
$bodyDataPage = "admin";
require $root . '/includes/head.php';
require $root . '/includes/header.php';

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function fmtDateDE(?string $iso) : string {
    if (!$iso) return '–';
    $t = strtotime($iso);
    if (!$t) return h($iso);
    return date('d.m.Y', $t);
}

function fmtMoneyDE($amount) : string {
    return number_format((float)$amount, 2, ',', '.') . ' €';
}

// 1) Kunden laden (alle non-admins). Wenn du NUR role='customer' willst, tausche WHERE entsprechend.
$stmt = $db->prepare("
    SELECT
        user_id, email, role, first_name, last_name,
        street, zip, city, country, created_at, phone, birthdate, customer_number
    FROM users
    WHERE role != 'admin'
    ORDER BY last_name COLLATE NOCASE ASC, first_name COLLATE NOCASE ASC
");
$res = $stmt->execute();

$users = [];
$userIds = [];

while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
    $uid = (int)$row['user_id'];
    $users[$uid] = $row;
    $userIds[] = $uid;
}

// 2) Bestellungen für diese Kunden laden und gruppieren
$ordersByUser = [];

if (!empty($userIds)) {
    // IN-Liste sicher bauen
    $placeholders = implode(',', array_fill(0, count($userIds), '?'));
    $sqlOrders = "
        SELECT order_id, customer_id, order_number, order_amount, order_status, created_at
        FROM orders
        WHERE customer_id IN ($placeholders)
        ORDER BY datetime(created_at) DESC
    ";

    $stmtO = $db->prepare($sqlOrders);

    // SQLite3 bindValue ist 1-indexed
    foreach ($userIds as $i => $uid) {
        $stmtO->bindValue($i + 1, $uid, SQLITE3_INTEGER);
    }

    $resO = $stmtO->execute();
    while ($o = $resO->fetchArray(SQLITE3_ASSOC)) {
        $cid = (int)$o['customer_id'];
        if (!isset($ordersByUser[$cid])) $ordersByUser[$cid] = [];
        $ordersByUser[$cid][] = $o;
    }
}
?>

<main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="admin.php"  class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-800 transition">← Zur Übersicht</a>

    <h1 class="text-3xl font-bold mb-10 text-center">Kunden verwalten</h1>

    <!-- Tabellenkopf -->
    <div class="grid grid-cols-3 sm:grid-cols-4 font-semibold bg-gray-100 p-3 border-b">
        <div>Name</div>
        <div>Email</div>
        <div class="hidden sm:block">Kunden-Nummer</div>
        <div class="text-right">Aktionen</div>
    </div>

    <?php if (empty($users)): ?>
            <div class="p-6 text-center text-gray-500 border-b">
                Keine Kunden vorhanden.
            </div>
        <?php else: ?>
            <?php foreach ($users as $uid => $u): ?>
                <?php
                    $name = trim(($u['first_name'] ?? '') . ' ' . ($u['last_name'] ?? ''));
                    if ($name === '') $name = '–';

                    $addressLines = [];
                    $street = trim((string)($u['street'] ?? ''));
                    $zip = trim((string)($u['zip'] ?? ''));
                    $city = trim((string)($u['city'] ?? ''));
                    $country = trim((string)($u['country'] ?? ''));

                    if ($street !== '') $addressLines[] = $street;
                    $line2 = trim($zip . ' ' . $city);
                    if ($line2 !== '') $addressLines[] = $line2;
                    if ($country !== '') $addressLines[] = $country;

                    $addressHtml = $addressLines ? implode("<br>", array_map('h', $addressLines)) : '–';

                    $birth = $u['birthdate'] ? fmtDateDE($u['birthdate']) : '–';
                    $phone = trim((string)($u['phone'] ?? ''));
                    $phone = $phone !== '' ? h($phone) : '–';

                    $userOrders = $ordersByUser[$uid] ?? [];
                ?>

                <div class="border-b">
                    <!-- Kopfzeile -->
                    <div class="grid grid-cols-3 sm:grid-cols-4 items-center p-3">
                        <div><?php echo h($name); ?></div>
                        <div><?php echo h($u['email'] ?? '–'); ?></div>
                        <div class="hidden sm:block text-center"><?php echo h($u['customer_number']?? '-') ?></div>

                        <div class="text-right">
                            <button class="btn-toggle-customer bg-gray-800 text-white px-3 py-1 rounded text-sm hover:bg-gray-700 transition">
                                Details
                            </button>
                        </div>
                    </div>

                    <!-- Ausklappblock -->
                    <div class="customer-details hidden bg-white p-4 text-sm text-gray-700">

                        <p class="mb-2">
                            <span class="font-semibold">Adresse:</span><br>
                            <?php echo $addressHtml; ?>
                        </p>

                        <p class="mb-2"><span class="font-semibold">Geburtsdatum:</span> <?php echo $birth; ?></p>

                        <p class="mb-4"><span class="font-semibold">Telefon:</span> <?php echo $phone; ?></p>

                        <!-- Bestellungen -->
                        <div class="mt-4">
                            <span class="font-semibold block mb-1">Bestellungen:</span>

                            <?php if (empty($userOrders)): ?>
                                <p class="text-gray-500">Keine Bestellungen vorhanden.</p>
                            <?php else: ?>
                                <ul class="list-disc ml-6 space-y-1">
                                    <?php foreach ($userOrders as $o): ?>
                                        <?php
                                            $oid = (int)$o['order_id'];
                                            $onr = $o['order_number'] ?? ('#' . $oid);
                                            $date = fmtDateDE($o['created_at'] ?? '');
                                            $status = h($o['order_status'] ?? '–');
                                            $amount = fmtMoneyDE($o['order_amount'] ?? 0);
                                        ?>
                                        <li>
                                            Bestellung <?php echo h($onr); ?> – <?php echo $date; ?> – Status: <?php echo $status; ?> – <?php echo $amount; ?>
                                            <a href="admin_bestellungdetails.php?id=<?php echo $oid; ?>"
                                               class="text-blue-600 hover:underline text-sm">
                                                ansehen
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
</main>

<!-- Link zum JavaScript über BASE_URL -->
<script src="<?php echo BASE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
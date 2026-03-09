<?php
$root = dirname(__DIR__);   // von /actions hoch ins Projekt-Root

require __DIR__ . '/../app/bootstrap.php';
// Zugriffsschutz
require_admin();

$page = "admin";
$bodyDataPage = "admin";
require $root . '/includes/head.php';
require $root . '/includes/header.php';

// DB verbinden
$db = db();


function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function moneyEUR($amount) { return number_format((float)$amount, 2, ',', '.') . ' €'; }

function statusBadge($status) {
    if ($status === 'active') return ['aktiv', 'bg-green-200 text-green-800'];
    return ['inaktiv', 'bg-gray-200 text-gray-800'];
}

$filterCategoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;

if ($filterCategoryId > 0) {
$sql = "
    WITH RECURSIVE subcats(category_id) AS (
        SELECT category_id
        FROM categories
        WHERE category_id = :cid

        UNION ALL

        SELECT c.category_id
        FROM categories c
        JOIN subcats s ON c.parent_id = s.category_id
    )
    SELECT
        p.id,
        p.product_number,
        p.name,
        p.price,
        p.status,
        p.category_id,
        c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON c.category_id = p.category_id
    WHERE p.category_id IN (SELECT category_id FROM subcats)
    ORDER BY p.created_at DESC, p.id DESC
";

$stmt = $db->prepare($sql);
$stmt->bindValue(':cid', $filterCategoryId, SQLITE3_INTEGER);
$res = $stmt->execute();

} else {
$sql = "
    SELECT
        p.id,
        p.product_number,
        p.name,
        p.price,
        p.status,
        p.category_id,
        c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON c.category_id = p.category_id
    ORDER BY p.created_at DESC, p.id DESC
";

$stmt = $db->prepare($sql);
$res = $stmt->execute();
}
$products = [];
while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
    $products[] = $row;
}
?>

<main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-6 flex items-center justify-between">
        <a href="admin.php"
        class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-800 transition">
            ← Zur Übersicht
        </a>

        <a href="admin_kategorien.php"
        class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-800 transition">
            Zu den Kategorien →
        </a>
    </div>

    <h1 class="text-3xl font-bold mb-10 text-center">Produkte verwalten</h1>

    <!-- Button: Neues Produkt anlegen -->
    <div class="flex justify-end mb-6">
        <a href="admin_produktdetails.php?neu=1"
           class="bg-gray-800 text-white px-5 py-2 rounded hover:bg-gray-700 transition">
            + Produkt hinzufügen
        </a>
    </div>

    <!-- Produkt-Tabelle -->
    <div class="bg-white shadow rounded-lg overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="py-3 px-4">Produkt-Nr.</th>
                        <th class="py-3 px-4">Bezeichnung</th>
                        <th class="py-3 px-4">Kategorie</th>
                        <th class="py-3 px-4">Preis</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aktionen</th>
                    </tr>
                </thead>

                <tbody id="product-table-body">
                    <?php if (empty($products)): ?>
                        <tr class="border-t">
                            <td class="py-6 px-4 text-center text-gray-500" colspan="6">
                                Keine Produkte gefunden.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $p): ?>
                            <?php [$label, $cls] = statusBadge($p['status'] ?? 'inactive'); ?>
                            <tr class="border-t">
                                <td class="py-3 px-4">
                                    <?php echo h($p['product_number'] ?? '–'); ?>
                                    <div class="text-xs text-gray-500">ID: <?php echo (int)$p['id']; ?></div>
                                </td>

                                <td class="py-3 px-4"><?php echo h($p['name']); ?></td>

                                <td class="py-3 px-4">
                                    <?php echo h($p['category_name'] ?? '–'); ?>
                                </td>

                                <td class="py-3 px-4"><?php echo moneyEUR($p['price'] ?? 0); ?></td>

                                <td class="py-3 px-4">
                                    <span class="px-2 py-1 text-sm rounded <?php echo $cls; ?>">
                                        <?php echo h($label); ?>
                                    </span>
                                </td>

                                <td class="py-3 px-4 text-right">
                                    <div class="flex flex-col sm:flex-row justify-end gap-2">

                                        <a href="admin_produktdetails.php?id=<?php echo (int)$p['id']; ?>"
                                        class="px-3 py-1 text-sm bg-gray-200 rounded hover:bg-gray-300 transition text-center">
                                            Ansehen
                                        </a>

                                        <form action="<?php echo BASE_URL; ?>/actions/admin_actions/admin_produkte_delete.php?id=<?php echo (int)$p['id']; ?>"
                                            method="post"
                                            onsubmit="return confirm('Produkt wirklich löschen?');">
                                            <button
                                                class="px-3 py-1 text-sm bg-red-500 text-white rounded hover:bg-red-600 transition text-center">
                                                Löschen
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
    </div>
</main>

<!-- Link zum JavaScript mit BASE_URL -->
<script src="<?php echo BASE_URL; ?>/assets/js/main.js"></script>
</html>
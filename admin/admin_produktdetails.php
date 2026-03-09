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

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// Mode
$isNew = isset($_GET['neu']) && $_GET['neu'] == '1';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$isNew && $id <= 0) {
    header('Location: admin_produkte.php');
    exit;
}

// Kategorien laden (für Dropdown)
$cats = [];
$res = $db->query("SELECT category_id, name, parent_id FROM categories ORDER BY name ASC");
while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
    $cats[] = $row;
}

// Defaults
$produkt_name = '';
$kategorie_id = 0;
$preis = '';
$bestand = 0;
$status = 'active';
$beschreibung = '';
$bild_url = '';
$special_status = '';

// Wenn Bearbeiten: Produkt laden
if (!$isNew) {
    $stmt = $db->prepare("SELECT * FROM products WHERE id = :id LIMIT 1");
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $p = $stmt->execute()->fetchArray(SQLITE3_ASSOC);

    if (!$p) {
        header('Location: admin_produkte.php');
        exit;
    }

    $produkt_name = $p['name'] ?? '';
    $kategorie_id = (int)($p['category_id'] ?? 0);
    $preis = (string)($p['price'] ?? '');
    $bestand = (int)($p['stock_quantity'] ?? 0);
    $status = $p['status'] ?? 'inactive'; // active/inactive
    $beschreibung = $p['description'] ?? '';
    $bild_url = $p['image_url'] ?? '';
    $special_status = $p['special_status'] ?? '';
}
?>
<main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Titel -->
    <h1 class="text-3xl font-bold mb-10 text-center">
        <?php echo $isNew ? "Neues Produkt anlegen" : "Produkt bearbeiten"; ?>
    </h1>

    <!-- Produktformular -->
    <div class="bg-white shadow rounded-lg p-8">

        <form id="product-form"
              action="<?php echo $isNew ? BASE_URL . '/actions/admin_actions/admin_produkt_save.php' : (BASE_URL . '/actions/admin_actions/admin_produkt_update.php?id=' . $id); ?>"
              method="post"
              enctype="multipart/form-data"
              class="space-y-6">

            <div>
                <label class="block mb-1 font-medium" for="produkt-name">Bezeichnung *</label>
                <input type="text" id="produkt-name" name="produkt_name"
                       class="w-full border rounded px-3 py-2"
                       required
                       value="<?php echo h($produkt_name); ?>">
            </div>

            <div>
                <label class="block mb-1 font-medium" for="kategorie-id">Kategorie *</label>
                <select id="kategorie-id" name="kategorie_id"
                        class="w-full border rounded px-3 py-2" required>
                    <option value="0" disabled <?php echo ($kategorie_id === 0 ? 'selected' : ''); ?>>Bitte wählen…</option>
                    <?php foreach ($cats as $c): ?>
                        <option value="<?php echo (int)$c['category_id']; ?>"
                            <?php echo ((int)$c['category_id'] === (int)$kategorie_id) ? 'selected' : ''; ?>>
                            <?php echo h($c['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium" for="preis">Preis (€) *</label>
                <input type="number" id="preis" name="preis" step="0.01" min="0"
                       class="w-full border rounded px-3 py-2"
                       required
                       value="<?php echo h($preis); ?>">
            </div>

            <div>
                <label class="block mb-1 font-medium" for="bestand">Bestand (Stück) *</label>
                <input type="number" id="bestand" name="bestand" min="0"
                       class="w-full border rounded px-3 py-2"
                       required
                       value="<?php echo (int)$bestand; ?>">
            </div>

            <div>
                <label class="block mb-1 font-medium" for="status">Status *</label>
                <select id="status" name="status"
                        class="w-full border rounded px-3 py-2" required>
                    <option value="active" <?php echo (($status ?? 'active') === 'active') ? 'selected' : ''; ?>>aktiv (sichtbar)</option>
                    <option value="inactive" <?php echo (($status ?? 'active') === 'inactive') ? 'selected' : ''; ?>>inaktiv (verborgen)</option>
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium" for="special_status">Special Status</label>
                <select id="special_status" name="special_status" class="w-full border rounded px-3 py-2">
                    <option value="" <?php echo ($special_status === '' || $special_status === null) ? 'selected' : ''; ?>>–</option>
                    <option value="new arrival" <?php echo ($special_status === 'new arrival') ? 'selected' : ''; ?>>new arrival</option>
                    <option value="bestseller" <?php echo ($special_status === 'bestseller') ? 'selected' : ''; ?>>bestseller</option>
                    <option value="almost sold out" <?php echo ($special_status === 'almost sold out') ? 'selected' : ''; ?>>almost sold out</option>
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium" for="bild">Produktbild (optional)</label>
                <input type="file" id="bild" name="bild"
                       accept="image/*"
                       class="w-full border rounded px-3 py-2">

                <?php if (!empty($bild_url)): ?>
                    <p class="mt-3 text-sm text-gray-600">Aktuelles Bild:</p>
                    <img src="<?= h(BASE_URL . '/' . ltrim($bild_url, '/')) ?>"
                        alt="Produktbild"
                        class="mt-2 h-32 object-cover rounded border">
                    <?php endif; ?>
            </div>

            <div>
                <label class="block mb-1 font-medium" for="beschreibung">Beschreibung</label>
                <textarea id="beschreibung" name="beschreibung"
                          class="w-full border rounded px-3 py-2 h-32"><?php echo h($beschreibung); ?></textarea>
            </div>

            <div class="flex justify-between mt-10 gap-4">

                <a href="admin_produkte.php"
                   class="px-5 py-2 border rounded hover:bg-gray-100 transition">
                    Zurück zur Übersicht
                </a>

                <div class="flex gap-4">
                    <?php if (!$isNew): ?>
                        <form action="<?php echo BASE_URL; ?>/actions/admin_actions/admin_produkt_delete.php?id=<?php echo (int)$id; ?>" method="post"
                              onsubmit="return confirm('Produkt wirklich löschen?');">
                            <button type="submit"
                                    class="px-5 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition">
                                Löschen
                            </button>
                        </form>
                    <?php endif; ?>

                    <button type="submit"
                            class="px-5 py-2 bg-gray-800 text-white rounded hover:bg-gray-700 transition">
                        Speichern
                    </button>
                </div>

            </div>

        </form>

    </div>

</main>

<!-- Link zum JavaScript -->
<script src="<?php echo BASE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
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

// Kategorien laden + Parent-Name dazu
$sql = "
    SELECT 
        c.category_id,
        c.category_number,
        c.name,
        c.parent_id,
        c.category_status,
        c.created_at,
        p.name AS parent_name
    FROM categories c
    LEFT JOIN categories p ON p.category_id = c.parent_id
    ORDER BY 
        CASE WHEN c.parent_id IS NULL OR c.parent_id = 0 THEN 0 ELSE 1 END,
        COALESCE(p.name, c.name) ASC,
        c.name ASC
";
$res = $db->query($sql);

$categories = [];
while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
    $categories[] = $row;
}

// Für Dropdown (Elternkategorie): nur Oberkategorien anbieten
$parents = [];
foreach ($categories as $c) {
    $pid = $c['parent_id'];
    if ($pid === null || (int)$pid === 0) {
        $parents[] = $c;
    }
}
?>
    <div class="mb-6"> <a href="admin.php" class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-800 transition"> ← Zur Übersicht </a></div>
        <h1 class="text-3xl font-bold mb-10 text-center">Kategorien verwalten</h1>

        <!-- Button: Formular anzeigen -->
        <div class="flex justify-end mb-6">
            <button id="btn-show-form"
                    class="bg-gray-800 text-white px-5 py-2 rounded hover:bg-gray-700 transition">
                + Kategorie hinzufügen
            </button>
        </div>

        <!-- Formular zum Hinzufügen (anfangs versteckt) -->
        <div id="add-category-form"
            class="hidden bg-white shadow rounded-lg p-6 mb-10">

            <h2 class="text-2xl font-semibold mb-4">Neue Kategorie hinzufügen</h2>

            <form id="form-add-category" action="<?php echo BASE_URL; ?>/actions/admin_actions/admin_kategorien_add.php" method="post" class="space-y-4">

                <div>
                    <label for="category-name" class="block mb-1 font-medium">Bezeichnung *</label>
                    <input type="text" id="category-name" name="category_name"
                        class="w-full border rounded px-3 py-2"
                        required>
                </div>

                <div>
                    <label for="parent-id" class="block mb-1 font-medium">Elternkategorie *</label>
                    <select id="parent-id" name="parent_id"
                            class="w-full border rounded px-3 py-2" required>
                        <option value="0">Keine (Oberkategorie)</option>

                        <?php foreach ($parents as $p): ?>
                            <option value="<?php echo (int)$p['category_id']; ?>">
                                <?php echo h($p['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="flex justify-end gap-4">
                    <button type="button" id="btn-cancel-form"
                            class="px-4 py-2 border rounded hover:bg-gray-100 transition">
                        Abbrechen
                    </button>

                    <button type="submit"
                            class="bg-gray-800 text-white px-5 py-2 rounded hover:bg-gray-700 transition">
                        Speichern
                    </button>
                </div>

            </form>
        </div>

        <!-- Kategorien-Tabelle -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="py-3 px-4">Kategorie-Nr.</th>
                        <th class="py-3 px-4">Bezeichnung</th>
                        <th class="py-3 px-4">Elternkategorie</th>
                        <th class="py-3 px-4 text-right">Aktionen</th>
                    </tr>
                </thead>

                <tbody id="category-table-body">

                    <?php if (empty($categories)): ?>
                    <tr class="border-t">
                        <td class="py-6 px-4 text-center text-gray-500" colspan="4">
                            Keine Kategorien vorhanden.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($categories as $c): ?>
                        <tr class="border-t">
                            <td class="py-3 px-4"><?php echo h($c['category_number'] ?? '-'); ?></td>
                            <td class="py-3 px-4"><?php echo h($c['name']); ?></td>
                            <td class="py-3 px-4">
                                <?php echo !empty($c['parent_name']) ? h($c['parent_name']) : '–'; ?>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="flex flex-col sm:flex-row justify-end gap-2">

                                    <!-- optional: Detailsseite, falls du eine baust -->
                                    <!-- <a href="admin_kategorie_details.php?id=<?php echo (int)$c['category_id']; ?>"
                                    class="px-3 py-1 text-sm bg-gray-200 rounded hover:bg-gray-300 transition text-center">
                                        Ansehen
                                    </a> -->
                                    <button
                                    type="button"
                                    class="btn-view px-3 py-1 text-sm bg-gray-200 rounded hover:bg-gray-300 transition text-center"
                                    data-id="<?php echo (int)$c['category_id']; ?>"
                                    data-name="<?php echo h($c['name']); ?>"
                                    data-parent="<?php echo h($c['parent_name'] ?? '–'); ?>"
                                    data-status="<?php echo h($c['category_status'] ?? 'active'); ?>"
                                    data-created="<?php echo h($c['created_at'] ?? ''); ?>"
                                    data-number="<?php echo h($c['category_number'] ?? ''); ?>"

                                    >
                                    Ansehen
                                    </button>

                                    <form action="<?php echo BASE_URL; ?>/actions/admin_actions/admin_kategorien_delete.php?id=<?php echo (int)$c['category_id']; ?>"
                                        method="post"
                                        onsubmit="return confirm('Kategorie wirklich löschen?');">
                                        <button
                                            class="btn-delete px-3 py-1 text-sm bg-red-500 text-white rounded hover:bg-red-600 transition text-center">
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
            <!-- Detail-View (toggle) -->
        <div id="category-detail-view" class="hidden bg-white shadow rounded-lg p-6 mt-8">
            <div class="flex items-start justify-between gap-4">
                <div>
                <h2 class="text-2xl font-semibold" id="detail-name">Kategorie</h2>
                <p class="text-gray-600 mt-1">
                    Kategorie-Nr. <span id="detail-number"></span>
                    <span class="text-gray-400">·</span>
                    ID <span id="detail-id"></span>
                </p>
                <p class="text-gray-600 mt-1">
                    Erstellt am: <span id="detail-created"></span>
                </p>
                </div>

                <button id="btn-close-detail"
                        class="px-4 py-2 border rounded hover:bg-gray-100 transition">
                Zurück
                </button>
                <hr class="my-6">
                <!-- Status -->
                <section>
                    <h3 class="text-xl font-semibold mb-3">Status</h3>

                    <form id="form-update-category-status"  method="post" class="flex flex-col sm:flex-row gap-3 items-start sm:items-end">
                        <input type="hidden" name="category_id" id="detail-category-id" value="">

                        <div class="w-full sm:w-64">
                            <label class="block mb-1 font-medium" for="detail-status">Kategorie-Status</label>
                            <select id="detail-status" name="category_status" class="w-full border rounded px-3 py-2" required>
                            <option value="active">aktiv</option>
                            <option value="inactive">inaktiv</option>
                            </select>
                        </div>

                        <button type="submit" form="form-update-category-status" formaction="<?php echo BASE_URL; ?>/actions/admin_actions/admin_kategorien_update_status.php"
                                class="bg-gray-800 text-white px-5 py-2 rounded hover:bg-gray-700 transition">
                            Speichern
                        </button>

                        <!-- optional -->
                        <a id="detail-products-link"
                            class="px-5 py-2 bg-gray-200 rounded hover:bg-gray-300 transition text-center"
                            href="#">
                            Produkte
                        </a>
                    </form>
                </section>
            </div>
        </div>

</main>
<!-- Link zum JavaScript -->
<script src="<?php echo BASE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
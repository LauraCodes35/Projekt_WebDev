<?php
require __DIR__ . '/app/bootstrap.php';

$db = db();

// 1. Slug → Hauptkategorie bestimmen
$slugToId = [
    'clothing'    => 1,
    'accessories' => 2,
    'shoes'       => 3
];

$selectedSlug = $_GET['category'] ?? 'all';
$selectedCategoryId = $slugToId[$selectedSlug] ?? null;

// Gender & Typ auslesen
$gender = $_GET['gender'] ?? 'all';
$type   = $_GET['type'] ?? 'all';
//Sortierung auslesen
$sort = $_GET['sort'] ?? 'standard';


$categoryIds = resolve_product_filter_category_ids(
    $db,
    $selectedCategoryId ? (int)$selectedCategoryId : null,
    $gender,
    $type
);


// 3. Sortierung verarbeiten

switch ($sort) {
    case 'price_asc':  $orderSQL = "ORDER BY price ASC"; break;
    case 'price_desc': $orderSQL = "ORDER BY price DESC"; break;
    case 'new':        $orderSQL = "ORDER BY id DESC"; break;
    case 'sale':       $orderSQL = "ORDER BY (special_status = 'sale') DESC, price ASC"; break;
    default:           $orderSQL = "ORDER BY RANDOM()"; break;
}

$products = fetch_product_cards($db, $categoryIds, $orderSQL);


$page = "shop";
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';

?>

    <section class="max-w-6xl mx-auto space-y-8">
    <button id="backToTopBtn" class="hidden fixed bottom-6 right-6 bg-gray-800 text-white px-4 py-2 rounded-lg shadow-lg">↑</button>


        <!-- Kopfbereich -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold">Produkte</h2>
                
            </div>

            <!-- Sortierung -->
            <div class="flex items-center gap-2">
                <form method="GET" id="sortForm">
                    
                    <!-- bestehende Filter beibehalten -->
                    <input type="hidden" name="category" value="<?php echo htmlspecialchars($_GET['category'] ?? 'all'); ?>">
                    <input type="hidden" name="gender"   value="<?php echo htmlspecialchars($_GET['gender'] ?? 'all'); ?>">
                    <input type="hidden" name="type"     value="<?php echo htmlspecialchars($_GET['type'] ?? 'all'); ?>">

                    <label for="sort" class="text-sm text-gray-600">Sortieren nach:</label>
                    <select id="sort" name="sort"
                            class="border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white"
                            onchange="document.getElementById('sortForm').submit()">
                        <option value="standard"   <?php if ($sort === 'standard')   echo 'selected'; ?>>Standard</option>
                        <option value="price_asc"  <?php if ($sort === 'price_asc')  echo 'selected'; ?>>Preis aufsteigend</option>
                        <option value="price_desc" <?php if ($sort === 'price_desc') echo 'selected'; ?>>Preis absteigend</option>
                        <option value="new"        <?php if ($sort === 'new')        echo 'selected'; ?>>Neuheiten</option>
                        <option value="sale"       <?php if ($sort === 'sale')       echo 'selected'; ?>>Sale</option>

                    </select>

                </form>
            </div>
        </div>



        <!-- FILTER (GET-Formular) -->
        <form id="filterForm" method="GET" class="space-y-4 border border-gray-200 rounded-xl p-4 bg-gray-50">
            <input type="hidden" name="category" value="<?php echo $selectedSlug; ?>">
            <input type="hidden" name="gender"   value="<?php echo $gender; ?>">
            <input type="hidden" name="type"     value="<?php echo $type; ?>">
            <!-- Kategorie -->
            <div class="flex flex-wrap items-center gap-3">
                <span class="text-sm font-semibold text-gray-700">Kategorie:</span>

                <button type="submit" name="category" value="clothing"  
                        class="px-4 py-1.5 text-sm rounded-full border border-gray-300 bg-white hover:bg-gray-100">
                    Kleidung
                </button>

                <button type="submit" name="category" value="accessories" 
                        class="px-4 py-1.5 text-sm rounded-full border border-gray-300 bg-white hover:bg-gray-100">
                    Accessoires
                </button>

                <button type="submit" name="category" value="shoes" 
                        class="px-4 py-1.5 text-sm rounded-full border border-gray-300 bg-white hover:bg-gray-100">
                        Schuhe</button>

                <button type="submit" name="category" value="all" 
                        class="px-4 py-1.5 text-sm rounded-full border">
                    Alle
                </button>
            </div>

            <!-- Geschlecht -->
            <div class="flex flex-wrap items-center gap-3">
                <span class="text-sm font-semibold text-gray-700">Für:</span>

                <button type="submit" name="gender" value="all"       
                class="px-3 py-1.5 text-sm rounded-full border">Alle</button>
                <button type="submit" name="gender" value="women"    
                class="px-3 py-1.5 text-sm rounded-full border border-gray-300 bg-white hover:bg-gray-100 ">Damen</button>
                <button type="submit" name="gender" value="men"      
                 class="px-3 py-1.5 text-sm rounded-full border border-gray-300 bg-white hover:bg-gray-100">Herren</button>
                <button type="submit" name="gender" value="kids"     
                 class="px-3 py-1.5 text-sm rounded-full border border-gray-300 bg-white hover:bg-gray-100">Kinder</button>
            </div>

            <!-- Typ -->
            <div class="space-y-2">
                <p class="text-sm font-semibold text-gray-700">Typ:</p>
                <div class="flex flex-wrap gap-2">

                    <!-- Kleidung -->
                    <button type="submit" name="type" value="all"        class="px-3 py-1.5 text-xs sm:text-sm rounded-full border">Alle</button>
                    <button type="submit" name="type" value="shirts"     class="px-3 py-1.5 text-xs sm:text-sm rounded-full border border-gray-300 bg-white hover:bg-gray-100">Shirts</button>
                    <button type="submit" name="type" value="hosen"        class="px-3 py-1.5 text-xs sm:text-sm rounded-full border border-gray-300 bg-white hover:bg-gray-100">Hosen</button>
                    <button type="submit" name="type" value="kleider"    class="px-3 py-1.5 text-xs sm:text-sm rounded-full border border-gray-300 bg-white hover:bg-gray-100">Kleider</button>
                    <!-- Accessoires -->
                    <button type="submit" name="type" value="brillen"    class="px-3 py-1.5 text-xs sm:text-sm rounded-full border border-gray-300 bg-white hover:bg-gray-100">Brillen</button>
                    <button type="submit" name="type" value="guertel"   class="px-3 py-1.5 text-xs sm:text-sm rounded-full border border-gray-300 bg-white hover:bg-gray-100">Gürtel</button>
                </div>
            </div>

        </form>



        <!-- PRODUKTGRID -->
        <div id="productGrid" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php foreach ($products as $p): ?>
                <a href="produktdetails.php?id=<?php echo $p['id']; ?>"
                class="product-card block group border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm hover:shadow-md transition">

                    <div class="w-full aspect-[3/4] overflow-hidden">
                        <img src="<?php echo $p['image_url']; ?>" 
                            alt="<?php echo $p['name']; ?>"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">

                    </div>

                    <div class="p-3 sm:p-4 space-y-1">
                        <p class="text-sm font-medium text-gray-900"><?php echo $p['name']; ?></p>
                        <p class="text-sm font-semibold text-gray-800"><?php echo number_format($p['price'], 2, ',', '.'); ?> €</p>
                    </div>

                </a>
            <?php endforeach; ?>
        </div>




        <!-- PAGINATION -->
        <div class="flex justify-center mt-8">
            <nav class="inline-flex items-center gap-1 text-sm">

                <a href="?page=1" class="px-3 py-2 rounded-lg border border-gray-300 bg-white hover:bg-gray-100">&laquo;</a>
                <a href="?page=1" class="px-3 py-2 rounded-lg border border-gray-900 bg-gray-900 text-white">1</a>
                <a href="?page=2" class="px-3 py-2 rounded-lg border border-gray-300 bg-white hover:bg-gray-100">2</a>
                <a href="?page=3" class="px-3 py-2 rounded-lg border border-gray-300 bg-white hover:bg-gray-100">3</a>
                <a href="?page=2" class="px-3 py-2 rounded-lg border border-gray-300 bg-white hover:bg-gray-100">&raquo;</a>

            </nav>
        </div>

    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

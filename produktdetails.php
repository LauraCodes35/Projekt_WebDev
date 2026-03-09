<?php
require __DIR__ . '/app/bootstrap.php';
$db = db();

$id = require_int_get('id');
if (!$id) {
    redirect_to('products.php');
}

$product = fetch_product_by_id($db, $id);
if (!$product) {
    echo "<p style='padding:20px'>Produkt nicht gefunden.</p>";
    exit;
}

$colorOptions = fetch_product_colors($db, $id);
$mainImageUrl = resolve_main_image_url($product, $colorOptions);

//HEader einbinden
$page = "shop";
$bodyDataPage = "produktdetails";
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<main class="max-w-6xl mx-auto px-4 py-10 flex-1">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- BILDERBEREICH -->
        <section id="imageSection">

            <!-- Hauptbild -->
            <div class="w-full aspect-square rounded-xl overflow-hidden shadow">
                <img id="mainImage"
                    src="<?php echo $mainImageUrl; ?>"
                    alt="<?php echo htmlspecialchars($product['name']); ?>"
                     class="w-full h-full object-contain hover:opacity-80 cursor-pointer transition">
            </div>

            <!-- Galerie klein -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-4">

                <img src="assets/img/600x400.svg"
                     class="gallery-thumb w-full aspect-square object-cover rounded-lg cursor-pointer hover:opacity-80"
                     data-full="assets/img/600x400.svg">

                <img src="assets/img/600x400.svg"
                     class="gallery-thumb w-full aspect-square object-cover rounded-lg cursor-pointer hover:opacity-80"
                     data-full="assets/img/600x400.svg">

                <img src="assets/img/600x400.svg"
                     class="gallery-thumb w-full aspect-square object-cover rounded-lg cursor-pointer hover:opacity-80"
                     data-full="assets/img/600x400.svg">

                <img src="assets/img/600x400.svg"
                     class="gallery-thumb w-full aspect-square object-cover rounded-lg cursor-pointer hover:opacity-80"
                     data-full="assets/img/600x400.svg">

            </div>

        </section>


        <!-- INFOS -->
        <section id="infoSection" class="space-y-6">

            <!-- Titel -->
             <h1 id="productName" class="text-3xl font-bold">
                <?php echo htmlspecialchars($product['name']); ?>
            </h1>


            <!-- Kurzbeschreibung -->
             <p id="productShortDesc" class="text-gray-700">
                <?php echo htmlspecialchars($product['description']); ?>
            </p>

            

            <!-- Preis -->
            <p id="productPrice" class="text-2xl font-semibold text-gray-900">
                <?php echo number_format($product['price'], 2, ',', '.'); ?> €
            </p>


            <!-- Farbauswahl -->
            <?php if (count($colorOptions) > 0): ?>
                <div id="colorWrapper" class="space-y-2">
                    <p class="text-sm font-medium">Farbe</p>
                    <div class="flex gap-3">

                        <?php foreach ($colorOptions as $c): ?>
                            <button 
                                class="colorOption w-8 h-8 rounded-full border-2 border-gray-900 hover:scale-105 transition"
                                data-color="<?php echo htmlspecialchars($c['color_name']); ?>"
                                data-image="<?php echo htmlspecialchars($c['image_url']); ?>"
                                style="background-color: <?php echo htmlspecialchars($c['color_hex']); ?>;">
                            </button>
                        <?php endforeach; ?>

                    </div>
                </div>
            <?php endif; ?>
            <!-- Button -->
            <form method="POST" action="actions/add_to_cart.php">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <input type="hidden" id="selectedColor" name="color">
                
                <div id="sizeWrapper" class="my-4">
                <p class="text-sm font-medium mb-2">Größe</p>

                <select id="sizeSelect" name="size"
                        class="border border-gray-300 rounded-lg px-4 py-2">
                    <option value="">Bitte wählen</option>
                    <option>S</option>
                    <option>M</option>
                    <option>L</option>
                    <option>XL</option>
                </select>
            </div>

                <button 
                    id="addToCartBtn"
                    class="w-full bg-gray-900 text-white py-3 rounded-lg font-semibold hover:bg-gray-700 transition my-4">
                    In den Warenkorb
                </button>
            </form>


            <!-- Hinweismeldung -->
            <p id="cartWarning"
               class="text-red-600 text-sm hidden">
                Bitte zuerst Farbe und Größe auswählen.
            </p>

            <!-- DETAILS (Akkordeon) -->
            <div class="border-t border-gray-300 pt-4">

                <button id="detailsToggle"
                        class="w-full flex justify-between items-center text-left text-lg font-medium py-2">
                    Details
                    <span id="detailsIcon" class="text-xl rotate-0 transition">+</span>
                </button>

                <div id="detailsContent" class="hidden text-gray-700 mt-2 space-y-3">
                    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                </div>

                </div>

            </div>

        </section>

    </div>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
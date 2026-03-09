<?php
require __DIR__ . '/app/bootstrap.php';

// Produkt entfernen
if (isset($_GET['remove'])) {
    $removeId = (int)$_GET['remove'];
    if (isset($_SESSION['cart'][$removeId])) {
        unset($_SESSION['cart'][$removeId]);
    }
    // Seite neu laden, um doppeltes Entfernen zu verhindern
    header('Location: ' . BASE_URL . '/warenkorb.php');
    exit;
}
$db = db();

//Produktdaten für Warenkorb holen mit helper-Funktion
$products = cart_products($db);

$page = "shop";
$bodyDataPage = "cart";
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';

?>
  
<main class="max-w-5xl mx-auto px-4 py-10 flex-1">

    <h1 class="text-3xl font-bold mb-10 text-center">Warenkorb</h1>

    <!-- ⭐ Warenkorbformular -->
    <form action="actions/update_cart.php" method="POST" id="cartForm" class="space-y-8">
        <!-- Wenn leer → leere Anzeige -->
        <?php if (empty($products)): ?>

            <p class="text-center text-gray-600 mt-10 text-xl">Ihr Warenkorb ist leer.</p>

            <div class="mt-8 flex justify-center">
                <a href="products.php"
                class="px-6 py-3 rounded-lg border border-gray-300 bg-white hover:bg-gray-100">
                    Weiter shoppen
                </a>
            </div>

    <?php else: ?>

        <!--           ⭐ EINZELNES PRODUKT          -->
        <?php foreach ($products as $p): ?>
        <?php 
            $id = $p['id'];
            $qty = $p['quantity'];
            $subtotal = $p['price'] * $qty;
        ?>
        <div class="cart-item flex gap-4 border-b pb-6"
            data-id="<?php echo $id; ?>"
            data-price="<?php echo $p['price']; ?>">

            <!-- Miniaturbild -->
            <img src="<?php echo $p['image_url']; ?>"
                alt="<?php echo htmlspecialchars($p['name']); ?>"
                class="cart-thumb w-24 h-24 object-cover rounded-lg shadow">

            <!-- Produktinfos -->
            <div class="flex-1 space-y-1">

                <h2 class="text-lg font-semibold">
                    <?php echo htmlspecialchars($p['name']); ?>
                </h2>

                <?php if ($p['color']): ?>
                    <p class="text-sm text-gray-600">Farbe: <?php echo htmlspecialchars($p['color']); ?></p>
                <?php endif; ?>

                <?php if ($p['size']): ?>
                    <p class="text-sm text-gray-600">Größe: <?php echo htmlspecialchars($p['size']); ?></p>
                <?php endif; ?>

                <p class="text-sm text-gray-900 font-medium">
                    Einzelpreis: <?php echo number_format($p['price'], 2, ',', '.'); ?> €
                </p>

                <!-- Menge -->
                <div class="flex items-center gap-2 mt-3 pt-2">

                    <button type="button"
                            class="qty-minus px-3 py-1 bg-gray-200 rounded"
                            data-target="qty-<?php echo $id; ?>">–</button>

                    <input type="number"
                        min="1"
                        name="item_qty[<?php echo $id; ?>]"
                        id="qty-<?php echo $id; ?>"
                        class="qty-input w-16 text-center border border-gray-300 rounded"
                        value="<?php echo $qty; ?>">

                    <button type="button"
                            class="qty-plus px-3 py-1 bg-gray-200 rounded"
                            data-target="qty-<?php echo $id; ?>">+</button>

                </div>

                <button type="button"
                        class="remove-item text-red-600 hover:underline"
                        data-id="<?php echo $id; ?>">
                    Produkt entfernen
                </button>

                <!-- Hidden Inputs -->
                <input type="hidden" name="item_id[]" value="<?php echo $id; ?>">
                <input type="hidden" name="item_color[<?php echo $id; ?>]" value="<?php echo $p['color']; ?>">
                <input type="hidden" name="item_size[<?php echo $id; ?>]" value="<?php echo $p['size']; ?>">

            </div>

            <!-- Zwischensumme -->
            <div class="flex items-start">
                <p class="text-lg font-semibold item-subtotal" id="subtotal-<?php echo $id; ?>">
                    <?php echo number_format($subtotal, 2, ',', '.'); ?> €
                </p>
            </div>

        </div>
        <?php endforeach; ?>
    <?php endif; ?>


        <!-- Gesamtsumme -->
        <div class="flex justify-between items-center text-xl font-semibold pt-6 border-t">
            <p>Zwischensumme:</p>
            <p id="cartTotal">39,90 €</p>
        </div>

        <!-- Buttons -->
        <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">
            <a href="products.php"
               class="px-6 py-3 rounded-lg border border-gray-300 bg-white text-center hover:bg-gray-100">
                Weiter einkaufen
            </a>

            <button type="submit"
                    name="action"
                    value="checkout"
                    class="px-6 py-3 rounded-lg bg-gray-900 text-white text-center hover:bg-gray-700">
                Zur Kasse
            </button>

        </div>

    </form>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

<!--PHP-Head-->
<?php
require __DIR__ . '/app/bootstrap.php';

// Datenbank öffnen (jetzt sauber über DB_PATH)
$db = db();

// Produktkarten für die Startseite holen
$newArrival = fetch_random_product_card_by_status($db, 'new arrival');
$bestseller = fetch_random_product_card_by_status($db, 'bestseller');
$items      = fetch_random_product_cards($db, 2);


$page = 'shop';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';

?>
<main class="px-4 py-10 space-y-16">
   <!-- Fehlermeldung -->  
        <?php $error = flash_get('error'); $success = flash_get('success');?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
    <!-- Willkommen, Sonderaktionen, etc -->
     <section class="max-w-6xl mx-auto">
            <h2 class="text-2xl font-bold mb-6 text-center">Nicht verpassen!</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">

               <!-- Karte 1 -->
                <!-- Bestseller -->
                <a href="produktdetails.php?id=<?php echo $bestseller['id']; ?>" class="block group">
                    <div class="w-full aspect-[1/1] overflow-hidden rounded shadow">
                        <img src="<?php echo $bestseller['image_url']; ?>" 
                            alt="" 
                            class="w-full h-full object-contain group-hover:scale-105 transition">

                    </div>
                    <p class="mt-3 text-lg font-medium text-gray-800 group-hover:underline"> 
                        Bestseller!
                    </p>
                </a>

                <!-- Karte 2 -->
               <!-- Neuheiten -->
                <a href="produktdetails.php?id=<?php echo $newArrival['id']; ?>" class="block group">
                    <div class="w-full aspect-[1/1] overflow-hidden rounded shadow">
                        <img 
                            src="<?php echo $newArrival['image_url']; ?>" 
                            class="w-full h-full object-contain group-hover:scale-105 transition">

                    </div>
                    <p class="mt-3 text-lg font-medium text-gray-800 group-hover:underline">
                        Gerade eingetroffen!
                    </p>
                </a>


            </div>
        </section>
        <!-- Artikelvorschläge -->
        <section class="max-w-6xl mx-auto">
            <h2 class="text-2xl font-bold mb-6 text-center">Für Dich</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">

                <!-- Karte 1 -->
                <a href="produktdetails.php?id=<?php echo $items[0]['id']; ?>" class="block group">
                    <div class="w-full aspect-[1/1] overflow-hidden rounded shadow">
                        <img 
                            src="<?php echo $items[0]['image_url']; ?>" 
                            class="w-full h-full object-contain group-hover:scale-105 transition">

                    </div>
                    <p class="mt-3 text-lg font-medium text-gray-800 group-hover:underline">
                        <?php echo $items[0]['name']; ?>
                    </p>
                </a>

                <!-- Karte 2 -->
                <a href="produktdetails.php?id=<?php echo $items[1]['id']; ?>" class="block group">
                    <div class="w-full aspect-[1/1] overflow-hidden rounded shadow">
                        <img 
                            src="<?php echo $items[1]['image_url']; ?>" 
                            class="w-full h-full object-contain group-hover:scale-105 transition">

                    </div>
                    <p class="mt-3 text-lg font-medium text-gray-800 group-hover:underline">
                        <?php echo $items[1]['name']; ?>
                    </p>
                </a>

                


            </div>
        </section>
        <!-- Links zu Registrierung, Newsletter und FAQ -->
        <section class="text-center max-w-xl mx-auto mb-10 sm:mb-20 lg:mb-32">
        <h2 class="text-2xl font-bold mb-6">Neugierig?</h2>

        <ul class="space-y-4 text-lg">
            <li>
                <a href="register.php" class="text-gray-700 hover:text-gray-900 underline">
                    Registrierung
                </a>
            </li>
            <li>
                <a href="newsletter.php" class="text-gray-700 hover:text-gray-900 underline">
                    Newsletter
                </a>
            </li>
            <li>
                <a href="faq.php" class="text-gray-700 hover:text-gray-900 underline">
                    FAQ
                </a>
            </li>
        </ul>
    </section>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
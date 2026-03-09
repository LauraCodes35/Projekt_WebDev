<?php
require __DIR__ . '/app/bootstrap.php';

$db = db();

$userData = current_user_data($db);
$isLoggedIn = !empty($userData);
$bodyDataLoggedIn = $isLoggedIn ? '1' : '0';

$bodyDataPage = 'checkout';

$cart = $_SESSION['cart'] ?? [];
$products = [];

$products = cart_products($db);


// Wenn Warenkorb leer: zurück
if (empty($products)) {
    header("Location: warenkorb.php");
    exit;
}

// Summen
$calc = compute_totals_from_cart($db, $_SESSION['cart'] ?? [], 4.90);

$subtotal = $calc['subtotal'];
$shipping = $calc['shipping'];
$total    = $calc['total'];

$page = "checkout";
require __DIR__ . '/includes/head.php';

require __DIR__ . '/includes/header.php';
?>

<main class="container mx-auto px-4 py-8 flex-grow">
    <section id="step-overview" class="hidden" >

    <!-- Titel -->
    <h2 class="text-xl font-bold mb-4">Bestellübersicht</h2>

    <!-- Container für die einzelnen Artikel -->
    <div id="overview-items">
    <?php foreach ($products as $p): ?>
        <?php
            $lineTotal = (float)$p['price'] * (int)$p['quantity'];
        ?>
        <div class="overview-item flex items-start border-b py-4">
            <img src="<?php echo htmlspecialchars($p['image_url'] ?: 'assets/img/600x400.svg'); ?>"
                 alt="<?php echo htmlspecialchars($p['name']); ?>"
                 class="w-20 h-20 object-cover mr-4 rounded">

            <div class="flex-grow">
                <p class="font-semibold"><?php echo htmlspecialchars($p['name']); ?></p>

                <?php if (!empty($p['color'])): ?>
                    <p class="text-sm text-gray-600">Farbe: <?php echo htmlspecialchars($p['color']); ?></p>
                <?php endif; ?>

                <?php if (!empty($p['size'])): ?>
                    <p class="text-sm text-gray-600">Größe: <?php echo htmlspecialchars($p['size']); ?></p>
                <?php endif; ?>

                <p class="text-sm text-gray-600">
                    Menge: <?php echo (int)$p['quantity']; ?>
                </p>

                <p class="text-sm text-gray-600">
                    Einzelpreis:
                    <?php echo number_format((float)$p['price'], 2, ',', '.'); ?> €
                </p>
            </div>

            <p class="font-semibold ml-4">
                <?php echo number_format($lineTotal, 2, ',', '.'); ?> €
            </p>
        </div>
    <?php endforeach; ?>
</div>

        
        

    <!-- Gesamtsumme -->
    <div id="overview-summary" class="mt-6 border-t pt-4">

        <div class="flex justify-between mb-1">
            <span>Zwischensumme</span>
            <span id="subtotal" data-subtotal="<?php echo number_format($subtotal, 2, '.', ''); ?>">
                <?php echo number_format($subtotal, 2, ',', '.'); ?> €
            </span>
        </div>

        <div class="flex justify-between mb-1">
            <span>Versandkosten</span>
            <span id="shipping" data-shipping="<?php echo number_format($shipping, 2, '.', ''); ?>">
                <?php echo number_format($shipping, 2, ',', '.'); ?> €
            </span>
        </div>

        <div class="flex justify-between font-bold mt-2">
            <span>Gesamtbetrag</span>
            <span id="total" data-total="<?php echo number_format($total, 2, '.', ''); ?>">
                <?php echo number_format($total, 2, ',', '.'); ?> €
            </span>
        </div>
    </div>

    <!-- Buttons unten -->
    <div class="flex justify-between mt-8">

        <button 
            id="btn-overview-back" 
            class="px-4 py-2 bg-gray-300 hover:bg-gray-400 transition rounded">
            Zurück
        </button>

        <button 
            id="btn-overview-next" 
            class="px-4 py-2 bg-blue-600 text-white hover:bg-blue-700 transition rounded">
            Weiter
        </button>

    </div>

</section>

<section id="step-auth" class="hidden">
    <div class="flex flex-col items-center w-full">
    <h2 class="text-xl font-bold mb-6">Wie möchten Sie fortfahren?</h2>

    <p class="mb-4 text-gray-700">
        Für ein optimales Einkaufserlebnis empfehlen wir die Erstellung eines Kontos.
    </p>

    <!-- Buttons -->
    <div class="space-y-4 max-w-sm">

        <!-- Login -->
        <button
            id="btn-auth-login"
            class="w-full px-4 py-3 border border-gray-300 rounded hover:bg-gray-100 transition">
            Einloggen
        </button>

        <!-- Registrieren (dominant) -->
        <button
            id="btn-auth-register"
            class="w-full px-4 py-3 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
            Konto erstellen
        </button>

        <!-- Kleinere Trennung -->
        <div class="text-center text-gray-500 text-sm">oder</div>

        <!-- Gastfortfahren (weniger dominant) -->
        <button
            id="btn-auth-guest"
            class="w-full px-4 py-3 border border-gray-300 rounded text-gray-700 hover:bg-gray-100 transition">
            Als Gast fortfahren
        </button>

    </div>
    </div>
    <!-- Navigation unten -->
    <div class="flex justify-between mt-10">

        <button 
            id="btn-auth-back"
            class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded">
            Zurück
        </button>
 
    </div>

</section>

<!-- Adresseingabe/-bestätigung je nach Login-Status -->
<section id="step-address" class="hidden">

    <?php
    $isLoggedIn = isset($_SESSION["user_id"]);
    ?>
    <!-- Für Gäste: Adresseingabeformular -->
    <?php if (!$isLoggedIn): ?>
        <div id="address-guest">

        <h2 class="text-xl font-bold mb-4">Lieferadresse</h2>

        <p class="text-gray-700 mb-4">Bitte geben Sie Ihre Lieferadresse ein.</p>

        <form id="guestAddressForm" class="space-y-4">

            <input type="text" id="guest-firstname" name="firstname"
                   class="required-field w-full border rounded px-3 py-2"
                   placeholder="Vorname">

            <input type="text" id="guest-lastname" name="lastname"
                   class="required-field w-full border rounded px-3 py-2"
                   placeholder="Nachname">

            <input type="text" id="guest-street" name="street"
                   class="required-field w-full border rounded px-3 py-2"
                   placeholder="Straße und Hausnummer">

            <input type="text" id="guest-zip" name="zip"
                   class="required-field w-full border rounded px-3 py-2"
                   placeholder="PLZ">

            <input type="text" id="guest-city" name="city"
                   class="required-field w-full border rounded px-3 py-2"
                   placeholder="Ort">

            <input type="email" id="guest-email" name="email"
                   class="required-field w-full border rounded px-3 py-2"
                   placeholder="E-Mail für Bestellbestätigung">
            <input type="text" id="guest-phone" name="phone"
                   class="w-full border rounded px-3 py-2"
                   placeholder="Ihre Telefonummer">
        </form>
         <div id="addressErrorGuest" class="hidden mb-4 text-red-600 text-sm">Bitte alle Pflichtfelder ausfüllen.</div>
        </div>
    <?php endif; ?>
        <!-- Falls eingeloggt, Adresse vorbefüllen -->
    <?php if ($isLoggedIn): ?>
        <div id="address-user">

        <h2 class="text-xl font-bold mb-4">Lieferadresse</h2>

        <p class="text-gray-700 mb-4">Bitte überprüfen Sie Ihre Lieferadresse.</p>

        <form id="userAddressForm" class="space-y-4">

            <input type="text" id="user-firstname" name="firstname"
                   class="required-field w-full border rounded px-3 py-2"
                   value="<?php echo htmlspecialchars($userData['first_name']); ?>"
                   placeholder="Vorname">

            <input type="text" id="user-lastname" name="lastname"
                   class="required-field w-full border rounded px-3 py-2"
                   value="<?php echo htmlspecialchars($userData['last_name']); ?>"
                   placeholder="Nachname">
            <input type="text" id="user-street" name="street"
                   class="required-field w-full border rounded px-3 py-2"
                   value="<?php echo htmlspecialchars($userData['street']); ?>"
                   placeholder="Straße und Hausnummer">

            <input type="text" id="user-zip" name="zip"
                   class="required-field w-full border rounded px-3 py-2"
                   value="<?php echo htmlspecialchars($userData['zip']); ?>"
                   placeholder="PLZ">
            <input type="text" id="user-city" name="city"
                   class="required-field w-full border rounded px-3 py-2"
                   value="<?php echo htmlspecialchars($userData['city']); ?>"
                   placeholder="Ort">

            <input type="email" id="user-email" name="email"
                   class="required-field w-full border rounded px-3 py-2"
                   value="<?php echo htmlspecialchars($userData['email']); ?>"
                   placeholder="E-Mail für Bestellbestätigung">
            <input type="text" id="user-phone" name="phone"
                   class="w-full border rounded px-3 py-2"
                value="<?php echo htmlspecialchars($userData['phone']); ?>"
                   placeholder="Ihre Telefonummer">
        </form>
        <div id="addressErrorUser" class="hidden mb-4 text-red-600 text-sm">Bitte alle Pflichtfelder ausfüllen.</div>
    </div>

    <?php endif; ?>
    <!-- Navigation unten, für beide gleich -->
    <div class="flex justify-between mt-8">

        <button 
            id="btn-address-back"
            class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded">
            Zurück
        </button>

        <button 
            id="btn-address-next"
            class="px-4 py-2 bg-blue-600 text-white hover:bg-blue-700 rounded">
            Weiter
        </button>

    </div>
</section>
<!-- Zahlung -->
 <section id="step-payment" class="hidden">

    <h2 class="text-xl font-bold mb-6">Zahlung auswählen</h2>

    <div id="paymentOptions" class="space-y-4">

        <!-- PayPal -->
        <div class="border rounded">
            <label class="flex items-center gap-3 p-4 cursor-pointer">
                <input type="radio" name="payment" value="paypal" id="pay-paypal" class="payment-radio">
                <span class="font-semibold">PayPal</span>

                <svg class="w-8 h-8 ml-auto" <svg viewBox="0 -9 58 58" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <rect x="0.5" y="0.5" width="57" height="39" rx="3.5" fill="white" stroke="#F3F3F3"></rect> <path fill-rule="evenodd" clip-rule="evenodd" d="M26.4388 20.2562L26.6913 18.6477L26.1288 18.6346H23.4429L25.3095 6.76505C25.3153 6.72911 25.3341 6.69575 25.3616 6.67201C25.3892 6.64827 25.4243 6.63525 25.4611 6.63525H29.9901C31.4937 6.63525 32.5313 6.94897 33.073 7.56826C33.327 7.85879 33.4887 8.16246 33.567 8.49653C33.6491 8.84713 33.6505 9.26596 33.5704 9.77689L33.5646 9.81405V10.1415L33.8186 10.2858C34.0324 10.3996 34.2024 10.5298 34.3328 10.6788C34.55 10.9273 34.6905 11.2431 34.7499 11.6173C34.8113 12.0022 34.791 12.4604 34.6905 12.979C34.5746 13.5755 34.3873 14.0951 34.1343 14.5202C33.9016 14.9119 33.6052 15.2369 33.2531 15.4886C32.9171 15.7279 32.5178 15.9095 32.0664 16.0257C31.6288 16.1399 31.1301 16.1975 30.583 16.1975H30.2305C29.9786 16.1975 29.7338 16.2886 29.5416 16.4517C29.3489 16.6183 29.2215 16.8459 29.1824 17.0947L29.1558 17.2396L28.7096 20.0747L28.6894 20.1787C28.684 20.2117 28.6748 20.2281 28.6613 20.2392C28.6493 20.2494 28.632 20.2562 28.615 20.2562H26.4388" fill="#28356A"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M34.0589 9.85181C34.0455 9.93848 34.03 10.027 34.0126 10.1181C33.4154 13.1934 31.372 14.2558 28.7623 14.2558H27.4335C27.1143 14.2558 26.8453 14.4881 26.7957 14.8038L25.9227 20.3573C25.8904 20.5647 26.0497 20.7514 26.2582 20.7514H28.615C28.894 20.7514 29.1311 20.5481 29.1751 20.2721L29.1982 20.1521L29.6419 17.3281L29.6705 17.1732C29.7139 16.8962 29.9515 16.6928 30.2305 16.6928H30.583C32.8663 16.6928 34.6538 15.7632 35.1763 13.0728C35.3944 11.9489 35.2815 11.0105 34.704 10.3505C34.5293 10.1516 34.3125 9.98635 34.0589 9.85181" fill="#298FC2"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M33.4342 9.60206C33.3429 9.57534 33.2488 9.5512 33.1522 9.52936C33.0551 9.50807 32.9557 9.48922 32.8533 9.47267C32.4951 9.41462 32.1025 9.38708 31.682 9.38708H28.1322C28.0447 9.38708 27.9617 9.40689 27.8874 9.44269C27.7236 9.52163 27.602 9.67707 27.5726 9.86736L26.8174 14.6641L26.7957 14.8039C26.8454 14.4882 27.1144 14.2558 27.4335 14.2558H28.7623C31.372 14.2558 33.4154 13.1929 34.0127 10.1181C34.0305 10.0271 34.0455 9.93856 34.0589 9.85189C33.9078 9.77146 33.7442 9.7027 33.568 9.64411C33.5244 9.62959 33.4795 9.61562 33.4342 9.60206" fill="#22284F"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M27.5726 9.86737C27.6021 9.67708 27.7236 9.52165 27.8874 9.44325C27.9622 9.40731 28.0447 9.38751 28.1322 9.38751H31.682C32.1025 9.38751 32.4951 9.41518 32.8534 9.47323C32.9557 9.48964 33.0551 9.50863 33.1522 9.52992C33.2488 9.55162 33.3429 9.5759 33.4342 9.60248C33.4795 9.61605 33.5244 9.63015 33.5684 9.64412C33.7446 9.70272 33.9084 9.77202 34.0595 9.85191C34.2372 8.71545 34.058 7.94168 33.4453 7.241C32.7698 6.46953 31.5507 6.1394 29.9906 6.1394H25.4615C25.1429 6.1394 24.8711 6.37174 24.8218 6.68803L22.9354 18.6796C22.8982 18.9168 23.0807 19.1309 23.3193 19.1309H26.1153L27.5726 9.86737" fill="#28356A"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M13.0946 23.5209H9.79248C9.56648 23.5209 9.3743 23.6855 9.339 23.9093L8.00345 32.4009C7.97695 32.5686 8.10638 32.7195 8.27584 32.7195H9.85225C10.0782 32.7195 10.2704 32.555 10.3057 32.3308L10.6659 30.0404C10.7006 29.8162 10.8932 29.6516 11.1188 29.6516H12.1641C14.3393 29.6516 15.5946 28.5959 15.9226 26.5042C16.0703 25.589 15.9288 24.87 15.5014 24.3664C15.0321 23.8134 14.1997 23.5209 13.0946 23.5209ZM13.4755 26.6224C13.2949 27.8106 12.3896 27.8106 11.5143 27.8106H11.0159L11.3655 25.5914C11.3863 25.4573 11.5021 25.3585 11.6374 25.3585H11.8658C12.4621 25.3585 13.0246 25.3585 13.3152 25.6994C13.4886 25.9027 13.5416 26.2049 13.4755 26.6224Z" fill="#28356A"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M23.0496 26.5199H21.4683C21.3336 26.5199 21.2171 26.6187 21.1964 26.7528L21.1264 27.1963L21.0159 27.0356C20.6736 26.5373 19.9101 26.3707 19.1483 26.3707C17.4008 26.3707 15.9084 27.698 15.6177 29.5598C15.4666 30.4885 15.6814 31.3766 16.2068 31.9959C16.6887 32.5653 17.3782 32.8026 18.1985 32.8026C19.6065 32.8026 20.3871 31.8947 20.3871 31.8947L20.3167 32.3354C20.2902 32.5038 20.4196 32.6549 20.5881 32.6549H22.0124C22.2389 32.6549 22.4301 32.4903 22.4659 32.2661L23.3205 26.8385C23.3475 26.6714 23.2185 26.5199 23.0496 26.5199ZM20.8453 29.6064C20.6928 30.5122 19.9759 31.1204 19.0613 31.1204C18.6022 31.1204 18.2353 30.9727 17.9995 30.6929C17.7658 30.415 17.6771 30.0194 17.7513 29.5787C17.8939 28.6805 18.6229 28.0524 19.5235 28.0524C19.9725 28.0524 20.3375 28.2022 20.578 28.4843C20.8188 28.7695 20.9145 29.1676 20.8453 29.6064Z" fill="#28356A"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M31.3495 26.6556H29.7604C29.6088 26.6556 29.4664 26.7312 29.3805 26.8576L27.1888 30.095L26.2598 26.9839C26.2014 26.7892 26.0223 26.6556 25.8195 26.6556H24.2581C24.0682 26.6556 23.9365 26.8416 23.9968 27.0208L25.7471 32.1718L24.1016 34.5014C23.9722 34.6849 24.1025 34.9372 24.3261 34.9372H25.9132C26.0639 34.9372 26.2048 34.8635 26.2903 34.7397L31.5754 27.089C31.702 26.906 31.572 26.6556 31.3495 26.6556" fill="#28356A"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M36.6469 23.5209H33.3444C33.1189 23.5209 32.9267 23.6855 32.8914 23.9093L31.5559 32.4009C31.5294 32.5686 31.6588 32.7195 31.8273 32.7195H33.5221C33.6794 32.7195 33.8141 32.6044 33.8387 32.4475L34.2178 30.0404C34.2525 29.8162 34.4453 29.6516 34.6707 29.6516H35.7156C37.8912 29.6516 39.1461 28.5959 39.4745 26.5042C39.6227 25.589 39.4803 24.87 39.0529 24.3664C38.584 23.8134 37.7521 23.5209 36.6469 23.5209ZM37.0279 26.6224C36.8478 27.8106 35.9424 27.8106 35.0666 27.8106H34.5689L34.9189 25.5914C34.9396 25.4573 35.0545 25.3585 35.1902 25.3585H35.4186C36.0144 25.3585 36.5774 25.3585 36.868 25.6994C37.0414 25.9027 37.094 26.2049 37.0279 26.6224Z" fill="#298FC2"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M46.5999 26.5199H45.0195C44.8839 26.5199 44.7685 26.6187 44.7482 26.7528L44.6782 27.1963L44.5671 27.0356C44.2248 26.5373 43.4619 26.3707 42.6999 26.3707C40.9526 26.3707 39.4607 27.698 39.1701 29.5598C39.0194 30.4885 39.2332 31.3766 39.7585 31.9959C40.2415 32.5653 40.9299 32.8026 41.7503 32.8026C43.1582 32.8026 43.9389 31.8947 43.9389 31.8947L43.8685 32.3354C43.842 32.5038 43.9713 32.6549 44.1408 32.6549H45.5647C45.7902 32.6549 45.9823 32.4903 46.0176 32.2661L46.8727 26.8385C46.8988 26.6714 46.7693 26.5199 46.5999 26.5199ZM44.3958 29.6064C44.2442 30.5122 43.5262 31.1204 42.6116 31.1204C42.1534 31.1204 41.7856 30.9727 41.5498 30.6929C41.3163 30.415 41.2283 30.0194 41.3016 29.5787C41.4451 28.6805 42.1732 28.0524 43.0738 28.0524C43.5228 28.0524 43.8878 28.2022 44.1283 28.4843C44.3701 28.7695 44.4657 29.1676 44.3958 29.6064Z" fill="#298FC2"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M48.3324 23.7543L46.9771 32.4013C46.9506 32.569 47.0799 32.7199 47.2484 32.7199H48.611C48.8375 32.7199 49.0296 32.5554 49.0643 32.3312L50.4008 23.84C50.4275 23.6724 50.298 23.5209 50.1295 23.5209H48.6038C48.4691 23.5213 48.3532 23.6202 48.3324 23.7543" fill="#298FC2"></path> </g></svg>
                </svg>
            </label>

            <div id="panel-paypal" class="payment-panel hidden p-4 border-t bg-gray-50">
                <p class="text-sm text-gray-700 mb-4">
                    Für die Zahlung mit PayPal benötigen wir Ihre PayPal-E-Mail.
                </p>

                <input type="email"
                       id="paypal-mail"
                       class="payment-required w-full border rounded px-3 py-2 mb-2"
                       placeholder="PayPal-E-Mail">

                <input type="text"
                       id="paypal-phone"
                       class="payment-required w-full border rounded px-3 py-2"
                       placeholder="Telefonnummer für PayPal-Bestätigung">

            </div>
        </div>

        <!-- Klarna -->
        <div class="border rounded">
            <label class="flex items-center gap-3 p-4 cursor-pointer">
                <input type="radio" name="payment" value="klarna" id="pay-klarna" class="payment-radio">
                <span class="font-semibold">Klarna</span>

                <svg class="w-8 h-8 ml-auto" viewBox="0 -9 58 58"  fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <rect x="0.5" y="0.5" width="57" height="39" rx="3.5" fill="#F4B6C7" stroke="#F3F3F3"></rect> <path fill-rule="evenodd" clip-rule="evenodd" d="M7.41299 25.7963H5V15H7.41299V25.7963ZM13.4398 15H11.0784C11.0784 16.9868 10.1885 18.8104 8.63709 20.0034L7.70155 20.7226L11.3264 25.7967H14.3068L10.9714 21.1277C12.5525 19.5116 13.4398 17.3373 13.4398 15ZM17.289 25.7933H15.0102V15.0021H17.289V25.7933ZM24.1766 18.3286V18.8061C23.5616 18.3754 22.8192 18.1223 22.0185 18.1223C19.8993 18.1223 18.1815 19.8857 18.1815 22.0611C18.1815 24.2365 19.8993 26 22.0185 26C22.8192 26 23.5616 25.7469 24.1766 25.3163V25.7933H26.3539V18.3286H24.1766ZM24.1694 22.0611C24.1694 23.1218 23.2861 23.9818 22.1966 23.9818C21.1071 23.9818 20.2238 23.1218 20.2238 22.0611C20.2238 21.0004 21.1071 20.1407 22.1966 20.1407C23.2861 20.1407 24.1694 21.0004 24.1694 22.0611ZM47.1454 18.8061V18.3286H49.3226V25.7933H47.1454V25.3163C46.5304 25.7469 45.788 26 44.9872 26C42.868 26 41.1502 24.2365 41.1502 22.0611C41.1502 19.8857 42.868 18.1223 44.9872 18.1223C45.788 18.1223 46.5304 18.3754 47.1454 18.8061ZM45.1654 23.9818C46.255 23.9818 47.1381 23.1218 47.1381 22.0611C47.1381 21.0004 46.255 20.1407 45.1654 20.1407C44.0758 20.1407 43.1926 21.0004 43.1926 22.0611C43.1926 23.1218 44.0758 23.9818 45.1654 23.9818ZM50.2675 24.5482C50.2675 23.7736 50.8792 23.1457 51.6337 23.1457C52.3882 23.1457 53 23.7736 53 24.5482C53 25.3227 52.3882 25.9507 51.6337 25.9507C50.8792 25.9507 50.2675 25.3227 50.2675 24.5482ZM37.2814 18.1278C36.4117 18.1278 35.5887 18.405 35.0384 19.1697V18.329H32.8706V25.7933H35.065V21.8706C35.065 20.7354 35.8065 20.1796 36.6993 20.1796C37.6562 20.1796 38.2063 20.7663 38.2063 21.8551V25.7933H40.3809V21.0463C40.3809 19.3092 39.0354 18.1278 37.2814 18.1278ZM29.7219 18.3287V19.3009C30.1583 18.7177 30.9715 18.3291 31.8557 18.3291V20.5013L31.8487 20.501L31.8435 20.5008L31.8379 20.5005L31.8298 20.5003C30.9684 20.5003 29.7269 21.1323 29.7269 22.3082V25.7933H27.4928V18.3287H29.7219Z" fill="#17120F"></path> </g>
                </svg>
            </label>

            <div id="panel-klarna" class="payment-panel hidden p-4 border-t bg-gray-50">
                <p class="text-sm text-gray-700 mb-4">
                    Zur Verifizierung mit Klarna benötigen wir Ihre Handynummer.
                </p>

                <input type="text"
                       id="klarna-phone"
                       class="payment-required w-full border rounded px-3 py-2 mb-2"
                       placeholder="Handynummer">

                <input type="email"
                       id="klarna-mail"
                       class="payment-required w-full border rounded px-3 py-2"
                       placeholder="E-Mail für Klarna-Bestätigung">
            </div>
        </div>

        <!-- Stripe -->
        <div class="border rounded">
            <label class="flex items-center gap-3 p-4 cursor-pointer">
                <input type="radio" name="payment" value="stripe" id="pay-stripe" class="payment-radio">
                <span class="font-semibold">Stripe</span>

                <svg class="w-8 h-8 ml-auto" viewBox="0 -9 58 58" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <rect x="0.5" y="0.5" width="57" height="39" rx="3.5" fill="white" stroke="#F3F3F3"></rect> <path fill-rule="evenodd" clip-rule="evenodd" d="M30.6556 14.3007L27.8667 14.9127V12.6007L30.6556 12V14.3007ZM36.4556 15.5813C35.3667 15.5813 34.6667 16.1027 34.2778 16.4653L34.1333 15.7627H31.6889V28.9773L34.4667 28.3767L34.4778 25.1693C34.8778 25.464 35.4667 25.8833 36.4444 25.8833C38.4333 25.8833 40.2444 24.2513 40.2444 20.6587C40.2333 17.372 38.4 15.5813 36.4556 15.5813ZM35.7889 23.39C35.1333 23.39 34.7444 23.152 34.4778 22.8573L34.4667 18.6527C34.7556 18.324 35.1556 18.0973 35.7889 18.0973C36.8 18.0973 37.5 19.2533 37.5 20.738C37.5 22.2567 36.8111 23.39 35.7889 23.39ZM49 20.772C49 17.8707 47.6222 15.5813 44.9889 15.5813C42.3444 15.5813 40.7444 17.8707 40.7444 20.7493C40.7444 24.1607 42.6333 25.8833 45.3444 25.8833C46.6667 25.8833 47.6667 25.5773 48.4222 25.1467V22.88C47.6667 23.2653 46.8 23.5033 45.7 23.5033C44.6222 23.5033 43.6667 23.118 43.5444 21.7807H48.9778C48.9778 21.7182 48.9818 21.5763 48.9864 21.4128C48.9926 21.1907 49 20.9287 49 20.772ZM43.5111 19.6953C43.5111 18.4147 44.2778 17.882 44.9778 17.882C45.6556 17.882 46.3778 18.4147 46.3778 19.6953H43.5111ZM27.8667 15.774H30.6556V25.6907H27.8667V15.774ZM24.7 15.774L24.8778 16.6127C25.5333 15.3887 26.8333 15.638 27.1889 15.774V18.3807C26.8444 18.256 25.7333 18.0973 25.0778 18.97V25.6907H22.3V15.774H24.7ZM19.3222 13.3147L16.6111 13.904L16.6 22.982C16.6 24.6593 17.8333 25.8947 19.4778 25.8947C20.3889 25.8947 21.0556 25.7247 21.4222 25.5207V23.22C21.0667 23.3673 19.3111 23.8887 19.3111 22.2113V18.188H21.4222V15.774H19.3111L19.3222 13.3147ZM12.7556 18.0407C12.1667 18.0407 11.8111 18.2107 11.8111 18.6527C11.8111 19.1353 12.423 19.3475 13.1822 19.6109C14.4198 20.0403 16.0487 20.6054 16.0556 22.6987C16.0556 24.7273 14.4667 25.8947 12.1556 25.8947C11.2 25.8947 10.1556 25.702 9.12222 25.2487V22.5513C10.0556 23.0727 11.2333 23.458 12.1556 23.458C12.7778 23.458 13.2222 23.288 13.2222 22.7667C13.2222 22.2321 12.5589 21.9878 11.7581 21.6928C10.5385 21.2435 9 20.6768 9 18.7887C9 16.7827 10.5 15.5813 12.7556 15.5813C13.6778 15.5813 14.5889 15.7287 15.5111 16.1027V18.766C14.6667 18.3013 13.6 18.0407 12.7556 18.0407Z" fill="#6772E5"></path> </g></svg>

            </label>

            <div id="panel-stripe" class="payment-panel hidden p-4 border-t bg-gray-50">
                <p class="text-sm text-gray-700 mb-4">
                    Stripe benötigt eine E-Mail zur Zahlungsbestätigung.
                </p>

                <input type="email"
                       id="stripe-mail"
                       class="payment-required w-full border rounded px-3 py-2"
                       placeholder="E-Mail für Stripe">
            </div>
        </div>

        <!-- Kreditkarte -->
        <div class="border rounded">
            <label class="flex items-center gap-3 p-4 cursor-pointer">
                <input type="radio" name="payment" value="card" id="pay-card" class="payment-radio">
                <span class="font-semibold">Kreditkarte</span>
                <div class="flex ml-auto gap-2">
                <svg class="w-10 h-6" viewBox="0 -9 58 58" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <rect x="0.5" y="0.5" width="57" height="39" rx="3.5" fill="white" stroke="#F3F3F3"></rect> <path d="M34.3102 28.9765H23.9591V10.5122H34.3102V28.9765Z" fill="#FF5F00"></path> <path d="M24.6223 19.7429C24.6223 15.9973 26.3891 12.6608 29.1406 10.5107C27.1285 8.93843 24.5892 7.99998 21.8294 7.99998C15.2961 7.99998 10 13.2574 10 19.7429C10 26.2283 15.2961 31.4857 21.8294 31.4857C24.5892 31.4857 27.1285 30.5473 29.1406 28.975C26.3891 26.8249 24.6223 23.4884 24.6223 19.7429" fill="#EB001B"></path> <path d="M48.2706 19.7429C48.2706 26.2283 42.9745 31.4857 36.4412 31.4857C33.6814 31.4857 31.1421 30.5473 29.1293 28.975C31.8815 26.8249 33.6483 23.4884 33.6483 19.7429C33.6483 15.9973 31.8815 12.6608 29.1293 10.5107C31.1421 8.93843 33.6814 7.99998 36.4412 7.99998C42.9745 7.99998 48.2706 13.2574 48.2706 19.7429" fill="#F79E1B"></path> </g>
                </svg>
                <svg class="w-10 h-6 ml-auto" viewBox="0 -9 58 58" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <rect x="0.5" y="0.5" width="57" height="39" rx="3.5" fill="white" stroke="#F3F3F3"></rect> <path d="M25.7516 27.4332H21.8901L24.3054 13.4325H28.1667L25.7516 27.4332Z" fill="#15195A"></path> <path d="M39.7499 13.7748C38.9882 13.4915 37.7802 13.1787 36.2865 13.1787C32.4731 13.1787 29.7878 15.0851 29.7713 17.8106C29.7396 19.8215 31.6939 20.9384 33.1556 21.6089C34.6495 22.2941 35.1574 22.7413 35.1574 23.352C35.1422 24.29 33.9502 24.7223 32.8384 24.7223C31.2967 24.7223 30.4707 24.4994 29.2153 23.9776L28.7069 23.7539L28.1665 26.8967C29.0722 27.2835 30.7408 27.6268 32.4731 27.6419C36.5249 27.6419 39.1627 25.765 39.1939 22.8605C39.2093 21.2667 38.1774 20.0454 35.9526 19.0475C34.602 18.4069 33.7749 17.9749 33.7749 17.3195C33.7908 16.7236 34.4745 16.1133 35.9991 16.1133C37.2544 16.0834 38.1768 16.3663 38.8755 16.6494L39.2247 16.7981L39.7499 13.7748V13.7748V13.7748Z" fill="#15195A"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M46.6618 13.4325H49.6486L52.7639 27.433H49.1885C49.1885 27.433 48.8386 25.8244 48.7278 25.3328H43.7699C43.6266 25.705 42.9595 27.433 42.9595 27.433H38.9078L44.6435 14.5941C45.0409 13.6855 45.7407 13.4325 46.6618 13.4325ZM46.4238 18.556C46.4238 18.556 45.2001 21.6689 44.8821 22.4732H48.0918C47.933 21.7733 47.2017 18.4219 47.2017 18.4219L46.9319 17.2156C46.8182 17.5262 46.6539 17.9533 46.543 18.2414C46.4679 18.4366 46.4173 18.568 46.4238 18.556Z" fill="#15195A"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M5.1589 13.4325H11.3716C12.2138 13.462 12.8971 13.7152 13.1194 14.6094L14.4696 21.0422C14.4697 21.0426 14.4699 21.043 14.47 21.0434L14.8832 22.9796L18.6649 13.4325H22.7481L16.6785 27.4184H12.5951L9.15337 15.253C7.96587 14.6021 6.6106 14.0786 5.09534 13.7154L5.1589 13.4325Z" fill="#15195A"></path> </g></svg>
                <svg class="w-10 h-6 ml-auto" fill="#000000" viewBox="0 -6 36 36" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="m33.6 24h-31.2c-1.325 0-2.4-1.075-2.4-2.4v-10.096h1.729l.39-.944h.873l.389.94h3.402v-.715l.304.72h1.766l.304-.732v.73h8.453v-1.544h.16c.114.004.147.014.147.204v1.342h4.373v-.359c.447.227.974.36 1.533.36.032 0 .063 0 .095-.001h-.005 1.84l.394-.94h.873l.385.94h3.546v-.894l.536.894h2.836v-5.904h-2.807v.697l-.393-.697h-2.886v.697l-.361-.697h-3.897c-.05-.003-.11-.004-.169-.004-.553 0-1.076.128-1.54.357l.021-.009v-.344h-2.688v.344c-.276-.218-.628-.349-1.011-.349-.047 0-.093.002-.138.006h.006-9.823l-.659 1.525-.677-1.525h-3.094v.697l-.341-.697h-2.64l-1.223 2.8v-6c0-1.325 1.075-2.4 2.4-2.4h31.2c1.325 0 2.4 1.075 2.4 2.4v10.48h-1.873c-.03-.002-.066-.002-.101-.002-.434 0-.837.13-1.173.353l.008-.005v-.346h-2.77c-.03-.002-.066-.003-.102-.003-.414 0-.799.13-1.113.352l.006-.004v-.346h-4.946v.346c-.382-.218-.84-.346-1.327-.346-.013 0-.026 0-.039 0h.002-3.263v.346c-.346-.223-.768-.355-1.221-.355-.072 0-.144.003-.215.01l.009-.001h-3.651l-.836.904-.782-.904h-5.454v5.908h5.352l.861-.918.811.918h3.299v-1.383h.46c.037.002.081.002.125.002.413 0 .808-.078 1.171-.219l-.022.008v1.594h2.72v-1.539h.131c.166 0 .183.006.183.174v1.366h8.266c.03.001.066.002.101.002.474 0 .916-.142 1.284-.385l-.009.005v.378h2.622c.037.001.081.002.125.002.491 0 .958-.101 1.382-.284l-.023.009v3.082c0 1.325-1.075 2.4-2.4 2.4zm-12.495-6.039h-1.018v-4.235h2.336c.067-.006.144-.01.223-.01.36 0 .702.077 1.01.216l-.016-.006c.313.172.522.5.522.876 0 .023-.001.045-.002.067v-.003c0 .011.001.025.001.038 0 .486-.293.904-.713 1.086l-.008.003c.201.072.369.195.494.354l.002.002c.11.181.176.401.176.635 0 .049-.003.096-.008.144l.001-.006v.838h-1.016v-.53c.01-.059.016-.128.016-.198 0-.233-.066-.451-.179-.636l.003.005c-.163-.124-.37-.199-.594-.199-.052 0-.104.004-.154.012l.006-.001h-1.082v1.547zm0-3.36v.951h1.23c.027.003.057.004.089.004.149 0 .291-.034.417-.094l-.006.003c.127-.083.21-.224.21-.385 0-.008 0-.015-.001-.023v.001c.001-.008.001-.017.001-.026 0-.152-.084-.285-.208-.354l-.002-.001c-.117-.053-.253-.084-.397-.084-.029 0-.058.001-.087.004h.004zm-9.025 3.359h-4.007v-4.234h4.07l1.245 1.388 1.287-1.388h3.233c1.148 0 1.706.457 1.706 1.395 0 .955-.577 1.419-1.76 1.419h-1.265v1.419h-1.967l-1.246-1.399-1.295 1.4zm3.501-3.78-1.554 1.67 1.554 1.724zm-6.499 2.055v.842h2.488l1.15-1.242-1.106-1.234h-2.533v.77h2.222v.863zm7.507-1.633v1.078h1.307c.4 0 .63-.204.63-.56 0-.34-.214-.519-.619-.519zm18.038 3.36h-1.954v-.91h1.946c.023.003.049.005.076.005.125 0 .241-.041.335-.111l-.001.001c.073-.068.119-.165.119-.273 0-.001 0-.002 0-.003 0-.004 0-.009 0-.013 0-.107-.048-.202-.123-.266-.084-.061-.189-.097-.302-.097-.019 0-.038.001-.056.003h.002l-.187-.006c-.914-.024-1.949-.052-1.949-1.305 0-.61.382-1.261 1.451-1.261h2.017v.902h-1.845c-.023-.003-.049-.004-.076-.004-.122 0-.236.031-.336.086l.004-.002c-.089.059-.148.16-.148.273 0 .01 0 .019.001.029v-.001.011c0 .142.092.262.22.304l.002.001c.099.031.213.05.331.05.02 0 .041-.001.061-.002h-.003l.549.014c.046-.005.1-.008.154-.008.377 0 .724.131.997.351l-.003-.002c.03.024.056.05.079.079l.001.001.012 1.612c-.291.338-.72.551-1.199.551-.062 0-.123-.004-.182-.01zm-3.949 0h-1.972v-.91h1.962c.022.003.048.005.074.005.127 0 .245-.041.341-.111l-.002.001c.073-.068.118-.166.118-.273 0-.001 0-.002 0-.003 0-.002 0-.005 0-.007 0-.108-.048-.206-.123-.272-.085-.061-.192-.097-.307-.097-.019 0-.038.001-.056.003h.002l-.186-.006c-.911-.024-1.945-.052-1.945-1.305 0-.61.38-1.261 1.447-1.261h2.028v.902h-1.856c-.023-.003-.049-.004-.075-.004-.121 0-.235.031-.334.086l.004-.002c-.093.065-.153.171-.153.291 0 .148.091.275.219.328l.002.001c.1.031.214.05.333.05.021 0 .043-.001.064-.002h-.003l.545.014c.046-.005.099-.007.152-.007.38 0 .73.131 1.006.351l-.003-.003c.19.21.307.489.307.796 0 .035-.002.071-.005.105v-.005c.003.883-.532 1.333-1.587 1.333zm-2.578 0h-3.38v-4.237h3.377v.875h-2.367v.77h2.312v.863h-2.312v.842l2.37.004v.88zm1.97-7.286h-2.061l-.394-.944h-2.102l-.382.944h-1.184c-.033.002-.072.003-.111.003-.514 0-.987-.177-1.361-.474l.005.003c-.341-.377-.549-.878-.549-1.429 0-.066.003-.132.009-.196l-.001.008c-.005-.056-.008-.121-.008-.187 0-.564.21-1.078.556-1.47l-.002.002c.357-.312.827-.502 1.342-.502.069 0 .136.003.203.01l-.008-.001h.98v.903h-.96c-.036-.005-.078-.008-.121-.008-.255 0-.486.098-.659.259l.001-.001c-.184.235-.295.535-.295.86 0 .035.001.07.004.104v-.005c-.004.038-.006.083-.006.128 0 .326.107.627.287.87l-.003-.004c.169.138.386.222.624.222.029 0 .057-.001.085-.004h-.004.454l1.431-3.33h1.52l1.713 4v-4h1.541l1.778 2.948v-2.948h1.04v4.232h-1.444l-1.92-3.178v3.178zm-3.499-3.518-.697 1.688h1.397zm-9.799 3.516h-1.012v-4.234h2.328c.072-.008.156-.012.241-.012.357 0 .696.079 1 .221l-.015-.006c.309.173.514.498.514.871 0 .024-.001.047-.002.07v-.003.031c0 .487-.29.906-.706 1.094l-.008.003c.201.076.37.198.499.354l.002.002c.11.18.176.398.176.632 0 .051-.003.101-.009.151l.001-.006v.831h-1.021l-.004-.534v-.08c.006-.045.01-.097.01-.151 0-.22-.063-.425-.173-.598l.003.005c-.163-.12-.368-.193-.59-.193-.052 0-.104.004-.154.012l.006-.001h-1.085v1.54zm0-3.353v.94h1.228c.029.003.063.005.097.005.147 0 .285-.034.408-.095l-.005.002c.127-.078.21-.216.21-.373 0-.009 0-.019-.001-.028v.001c.001-.008.001-.017.001-.026 0-.151-.086-.282-.212-.347l-.002-.001c-.12-.052-.259-.083-.406-.083-.026 0-.052.001-.077.003h.003zm-10.716 3.353h-2.056l-.389-.944h-2.108l-.392.944h-1.1l1.813-4.234h1.503l1.721 4.007v-4.007h1.651l1.324 2.871 1.217-2.871h1.685v4.232h-1.04l-.002-3.312-1.467 3.313h-.888l-1.471-3.318v3.318zm-3.504-3.516-.689 1.688h1.382zm18.888 3.515h-1.032v-4.233h1.033v4.232zm-6.386 0h-3.374v-4.233h3.38v.88h-2.368v.763h2.311v.869h-2.313v.846h2.368v.874z"></path></g></svg>
                </div>
                </label>

            <div id="panel-card" class="payment-panel hidden p-4 border-t bg-gray-50">
                <p class="text-sm text-gray-700 mb-4">
                    Diese Kreditkartenzahlung wird nur simuliert. Bitte geben Sie Dummy-Daten ein.
                </p>

                <input type="text"
                       id="card-number"
                       class="payment-required w-full border rounded px-3 py-2 mb-2"
                       placeholder="Kartennummer">

                <input type="text"
                       id="card-holder"
                       class="payment-required w-full border rounded px-3 py-2 mb-2"
                       placeholder="Karteninhaber">

                <div class="flex gap-4">
                    <input type="text"
                           id="card-exp"
                           class="payment-required w-full border rounded px-3 py-2"
                           placeholder="MM/YY">

                    <input type="text"
                           id="card-cvc"
                           class="payment-required w-full border rounded px-3 py-2"
                           placeholder="CVC">
                </div>
            </div>
        </div>

    </div>

    <div id="paymentError" class="hidden mt-4 text-red-600 text-sm">
        Bitte alle Pflichtfelder ausfüllen.
    </div>

    <div class="flex justify-between mt-8">
        <button 
            id="btn-payment-back"
            class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded">
            Zurück
        </button>

        <button 
            id="btn-payment-next"
            class="px-4 py-2 bg-blue-600 text-white hover:bg-blue-700 rounded">
            Weiter
        </button>
    </div>

</section>
<!-- Bestellübersicht und Abschluss -->
 <section id="step-confirm" class="hidden">

    <h2 class="text-xl font-bold mb-6">Bestellung bestätigen</h2>

    <!-- Zusammenfassung: Adresse -->
    <div class="border rounded p-4 bg-gray-50 mb-6">
        <h3 class="font-semibold mb-2">Lieferadresse</h3>
        <p id="conf-name"></p>
        <p id="conf-street"></p>
        <p><span id="conf-zip"></span> <span id="conf-city"></span></p>
        <p id="conf-mail"></p>
        <p id="conf-phone"></p>
    </div>

    <!-- Zusammenfassung: Zahlung -->
    <div class="border rounded p-4 bg-gray-50 mb-6">
        <h3 class="font-semibold mb-2">Zahlungsart</h3>
        <p id="conf-payment-method" class="font-semibold"></p>

        <!-- Zahlungsspezifische Infos -->
        <div id="conf-paypal" class="hidden mt-2 text-sm text-gray-700"></div>
        <div id="conf-klarna" class="hidden mt-2 text-sm text-gray-700"></div>
        <div id="conf-stripe" class="hidden mt-2 text-sm text-gray-700"></div>
        <div id="conf-card" class="hidden mt-2 text-sm text-gray-700"></div>
    </div>

    <!-- Zusammenfassung: Gesamtsumme -->
    <div class="border rounded p-4 bg-gray-50 mb-6">
        <h3 class="font-semibold mb-2">Gesamt</h3>
        <p>Zwischensumme: <span id="conf-subtotal"></span></p>
        <p>Versandkosten: <span id="conf-shipping"></span></p>
        <p class="font-bold mt-2">Gesamtbetrag: <span id="conf-total"></span></p>
    </div>

    <!-- Buttons -->
    <div class="flex justify-between mt-8">
        <button 
            id="btn-confirm-back"
            class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded">
            Zurück
        </button>

        <button 
            id="btn-confirm-submit"
            class="px-4 py-2 bg-green-600 text-white hover:bg-green-700 rounded">
            Zahlung bestätigen
        </button>
    </div>

</section>
<section id="step-success" class="hidden text-center">
    <div class="w-16 h-16 mx-auto mb-6 animate-bounce">
        <div class="w-full h-full stroke-emerald-300 fill-emerald-300"><svg viewBox="0 0 56 56" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="M 23.6641 52.3985 C 26.6407 55.375 29.3594 55.3516 32.3126 52.3985 L 35.9219 48.8125 C 36.2969 48.4610 36.6250 48.3203 37.1172 48.3203 L 42.1797 48.3203 C 46.3749 48.3203 48.3204 46.3985 48.3204 42.1797 L 48.3204 37.1172 C 48.3204 36.625 48.4610 36.2969 48.8124 35.9219 L 52.3749 32.3125 C 55.3749 29.3594 55.3514 26.6407 52.3749 23.6641 L 48.8124 20.0547 C 48.4610 19.7031 48.3204 19.3516 48.3204 18.8829 L 48.3204 13.7969 C 48.3204 9.625 46.3985 7.6563 42.1797 7.6563 L 37.1172 7.6563 C 36.6250 7.6563 36.2969 7.5391 35.9219 7.1875 L 32.3126 3.6016 C 29.3594 .6250 26.6407 .6485 23.6641 3.6016 L 20.0547 7.1875 C 19.7032 7.5391 19.3516 7.6563 18.8828 7.6563 L 13.7969 7.6563 C 9.6016 7.6563 7.6563 9.5782 7.6563 13.7969 L 7.6563 18.8829 C 7.6563 19.3516 7.5391 19.7031 7.1876 20.0547 L 3.6016 23.6641 C .6251 26.6407 .6485 29.3594 3.6016 32.3125 L 7.1876 35.9219 C 7.5391 36.2969 7.6563 36.625 7.6563 37.1172 L 7.6563 42.1797 C 7.6563 46.3750 9.6016 48.3203 13.7969 48.3203 L 18.8828 48.3203 C 19.3516 48.3203 19.7032 48.4610 20.0547 48.8125 Z M 26.2891 49.7734 L 21.8828 45.3438 C 21.3672 44.8047 20.8282 44.5938 20.1016 44.5938 L 13.7969 44.5938 C 11.7110 44.5938 11.3828 44.2656 11.3828 42.1797 L 11.3828 35.875 C 11.3828 35.1719 11.1719 34.6329 10.6563 34.1172 L 6.2266 29.7109 C 4.7501 28.2109 4.7501 27.7891 6.2266 26.2891 L 10.6563 21.8829 C 11.1719 21.3672 11.3828 20.8282 11.3828 20.1016 L 11.3828 13.7969 C 11.3828 11.6875 11.6876 11.3829 13.7969 11.3829 L 20.1016 11.3829 C 20.8282 11.3829 21.3672 11.1953 21.8828 10.6563 L 26.2891 6.2266 C 27.7891 4.7500 28.2110 4.7500 29.7110 6.2266 L 34.1172 10.6563 C 34.6328 11.1953 35.1719 11.3829 35.8750 11.3829 L 42.1797 11.3829 C 44.2657 11.3829 44.5938 11.7109 44.5938 13.7969 L 44.5938 20.1016 C 44.5938 20.8282 44.8282 21.3672 45.3439 21.8829 L 49.7733 26.2891 C 51.2498 27.7891 51.2498 28.2109 49.7733 29.7109 L 45.3439 34.1172 C 44.8282 34.6329 44.5938 35.1719 44.5938 35.875 L 44.5938 42.1797 C 44.5938 44.2656 44.2657 44.5938 42.1797 44.5938 L 35.8750 44.5938 C 35.1719 44.5938 34.6328 44.8047 34.1172 45.3438 L 29.7110 49.7734 C 28.2110 51.2500 27.7891 51.2500 26.2891 49.7734 Z M 24.3438 39.2266 C 25.0235 39.2266 25.5391 38.9453 25.8907 38.5234 L 38.8985 20.3360 C 39.1563 19.9609 39.2969 19.5391 39.2969 19.1407 C 39.2969 18.1094 38.5001 17.2891 37.4219 17.2891 C 36.6485 17.2891 36.2266 17.5469 35.7579 18.2266 L 24.2735 34.3985 L 18.3438 27.8594 C 17.9454 27.4141 17.5001 27.2266 16.9141 27.2266 C 15.7657 27.2266 14.9454 28.0000 14.9454 29.0782 C 14.9454 29.5469 15.1094 29.9922 15.4376 30.3203 L 22.8907 38.6172 C 23.2423 38.9922 23.6876 39.2266 24.3438 39.2266 Z"></path></g></svg></div>
    </div>

    <h2 class="text-2xl font-bold mb-6">Vielen Dank für Ihre Bestellung!</h2>

    <div class="mx-auto max-w-md bg-gray-50 border rounded p-6 mb-8">
        <p class="text-gray-700 mb-4">
            Ihre Bestellung wurde erfolgreich übermittelt.
        </p>

        <p class="text-gray-700">
            Eine Bestätigungsmail wird in Kürze an Sie gesendet.
        </p>
    </div>

    <button
        id="btn-success-shop"
        class="px-6 py-3 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
        Zurück zum Shop
    </button>

</section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

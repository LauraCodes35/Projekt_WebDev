<?php
require __DIR__ . '/app/bootstrap.php';
// Return zum Checkout checken
$return = $_GET['return'] ?? null;
$step   = $_GET['step'] ?? null;

$db = db();

$register_success = false;
$register_error = '';
$email_exists = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $first  = clean_string($_POST['first_name'] ?? '');
    $last   = clean_string($_POST['last_name'] ?? '');
    $email  = normalize_email($_POST['email'] ?? '');
    $pw     = (string)($_POST['password'] ?? '');
    $pw2    = (string)($_POST['password_confirm'] ?? '');

    $street = clean_string($_POST['street'] ?? '');
    $zip    = clean_string($_POST['zip'] ?? '');
    $city   = clean_string($_POST['city'] ?? '');

    $birthdate = clean_string($_POST['birthdate'] ?? '');
    $phone     = clean_string($_POST['phone'] ?? '');

    $country = 'Deutschland';


    $register_error = validate_registration($_POST);

    // E-Mail bereits vergeben?
    if ($register_error === '' && user_email_exists($db, $email)) {
    $email_exists = true;
    $register_error = 'Diese E-Mail-Adresse ist bereits registriert.';
    }


    // Insert nur wenn weiterhin ok
    if ($register_error === '') {
        $hash = password_hash($pw, PASSWORD_DEFAULT);
        $customerNumber = generate_next_customer_number($db);

        try {
            $newUserId = create_customer($db, [
                'email'           => $email,
                'hash'            => $hash,
                'customer_number' => $customerNumber,

                'first_name'      => $first,
                'last_name'       => $last,
                'street'          => $street,
                'zip'             => $zip,
                'city'            => $city,
                'phone'           => $phone,
                'birthdate'       => $birthdate,
                'country'         => $country,
            ]);

            login_user_session($newUserId, 'customer', $email, $first);

            $target = build_return_url($return, $step);
            if ($target) {
                redirect_to($target);
            }

            $register_success = true;

        } catch (SQLite3Exception $e) {
            $register_error = 'Registrierung fehlgeschlagen. Bitte später erneut versuchen.';
            $register_success = false;
        }

            }
}

$page = "shop";
$bodyDataPage = "register";
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<main class="max-w-5xl mx-auto px-4 py-10 flex-1">

    <section id="registerView" class="space-y-8 py-16 <?= $register_success ? 'hidden' : '' ?>">

        <h2 class="text-3xl font-bold text-center">Jetzt registrieren</h2>

        <!-- Allgemeine Fehlermeldung -->
        <p id="regError" class="<?= $register_error ? 'text-red-600 text-center' : 'hidden text-red-600 text-center' ?>">
            <?= htmlspecialchars($register_error) ?>
        </p>


        <form id="registerForm" action="" method="POST" class="space-y-6" novalidate>

            <!-- Persönliche Daten -->
            <div class="space-y-4">

                <div>
                    <input 
                        id="firstName"
                        name="first_name"
                        type="text"
                        placeholder="Vorname (optional)"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2"
                    >
                </div>

                <div>
                    <input 
                        id="lastName"
                        name="last_name"
                        type="text"
                        placeholder="Nachname (optional)"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2"
                    >
                </div>

                <div>
                    <input 
                        id="birthdate"
                        name="birthdate"
                        type="date"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2"
                    >
                    <p class="text-xs text-gray-500 mt-1">
                        Verrate uns deinen Geburtstag und lass dich an deinem Ehrentag mit einem Rabatt überraschen!
                    </p>
                </div>

            </div>

            <!-- Zugangsdaten -->
            <div class="space-y-4">

                <div>
                    <input 
                        id="email"
                        name="email"
                        type="email"
                        placeholder="E-Mail-Adresse *"
                        class="required-field w-full border border-gray-300 rounded-lg px-3 py-2"
                    >
                </div>

                <div>
                    <input 
                        id="password"
                        name="password"
                        type="password"
                        placeholder="Passwort * (mind. 8 Zeichen)"
                        class="required-field w-full border border-gray-300 rounded-lg px-3 py-2"
                    >
                </div>

                <div>
                    <input 
                        id="passwordConfirm"
                        name="password_confirm"
                        type="password"
                        placeholder="Passwort bestätigen"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2"
                    >
                </div>

            </div>

            <!-- Kontakt -->
            <div class="space-y-4">
                <div>
                    <input 
                        id="phone"
                        name="phone"
                        type="text"
                        placeholder="Telefon (optional)"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2"
                    >
                </div>
            </div>

            <!-- Adresse -->
            <div class="space-y-4">

                <div>
                    <input 
                        id="street"
                        name="street"
                        type="text"
                        placeholder="Straße & Hausnummer (optional)"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2"
                    >
                </div>

                <div class="flex gap-4">
                    <div class="flex-1">
                        <input 
                            id="zip"
                            name="zip"
                            type="text"
                            placeholder="PLZ (optional)"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2"
                        >
                    </div>
                    <div class="flex-1">
                        <input 
                            id="city"
                            name="city"
                            type="text"
                            placeholder="Ort (optional)"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2"
                        >
                    </div>
                </div>

                <!-- DSE und AGB Zustimmung -->
                <div class="flex items-center   space-x-2">
                    <input 
                        id="terms"
                        name="terms"
                        type="checkbox"
                        class="required-field h-4 w-4"
                        required
                    >
                    <label for="terms" class="text-sm text-gray-700">
                        Ich akzeptiere die 
                        <a href="agb.php" class="text-blue-600 hover:underline" target="_blank">AGB</a> und die 
                        <a href="dse.php" class="text-blue-600 hover:underline" target="_blank">Datenschutzerklärung</a>.
                    </label>

            </div>


            <!-- Absenden -->
            <button 
                type="submit"
                class="w-full bg-gray-800 text-white text-xl py-4 rounded-lg hover:bg-gray-900 transition transform hover:scale-105"
            >
                Konto anlegen
            </button>

        </form>

        <div class="text-center pt-4">
            <a href="login.php" class="text-gray-700 hover:text-gray-900">
                Bereits registriert? Hier einloggen
            </a>
        </div>

    </section>
    <!-- Kunde bei erfolgreicher Registrierung willkommen heißen -->
        <section id="registerSuccess" class="<?= $register_success ? '' : 'hidden' ?> space-y-6 py-16 text-center">


        <h2 class="text-3xl font-bold text-green-700">Registrierung erfolgreich!</h2>

        <p class="text-lg text-gray-700">
            Viel Spaß beim Shoppen!
        </p>

        <p class="text-gray-600">
            Schau in deine E-Mails – wir haben dir einen kleinen Willkommensrabatt geschickt.
        </p>

        <div class="flex flex-col gap-4 max-w-xs mx-auto pt-6">
            <a href="index.php"
            class="w-full bg-gray-800 text-white py-3 rounded-lg hover:bg-gray-900 transition transform hover:scale-105">
                Zum Shop
            </a>

            <a href="customer_view.php"
            class="w-full bg-gray-800 text-white py-3 rounded-lg hover:bg-gray-900 transition transform hover:scale-105">
                Zum Kundenkonto
            </a>
        </div>

    </section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

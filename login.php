<?php
require __DIR__ . '/app/bootstrap.php';

$db = db();


// Wurde das Loginformular abgeschickt?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = normalize_email($_POST['email'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    $user = find_user_by_email($db, $email);

    if ($user && password_verify($password, $user['password_hash'])) {

        regenerate_session_keep_cart();

        login_user_session(
            (int)$user['user_id'],
            (string)$user['role'],
            (string)$user['email'],
            user_display_name($user)
        );

        if (($user['role'] ?? '') === 'admin') {
            redirect_to(BASE_URL . '/admin/admin.php');
        }

        // Nur interne/relative Ziele erlauben (Open Redirect verhindern)
        $return = safe_return_target($_GET['return'] ?? null, 'index.php');
        redirect_to($return);

    } 
    else {
        $loginError = true;
    }
}

$page = "shop";
$bodyDataPage = "login";
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main class="px-4 py-10 max-w-md mx-auto space-y-8">
    <!-- Login-Ansicht -->
    <section id="loginView" class="space-y-8 py-16">
    <!-- Fehlermeldung -->  
        <?php $error = flash_get('error'); $success = flash_get('success');?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <h2 class="text-2xl font-bold text-center">Herzlich willkommen! Bitte loggen Sie sich ein.</h2>

        <!-- Fehlermeldung -->
        <p id="errorMessage" 
            class="<?php echo isset($loginError) ? 'text-red-600 text-center' : 'hidden'; ?>"> Falsche E-Mail oder falsches Passwort. Bitte versuchen Sie es erneut.</p>


        <form class="space-y-4" method="POST">
            <!-- E-Mail -->
            <div>
                <label for="loginEmail" class="block mb-1 font-medium">E-Mail-Adresse</label>
                <input 
                    id="loginEmail"
                    name="email"
                    type="email"
                    placeholder="name@beispiel.de"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2"
                >
            </div>

            <!-- Passwort + "Passwort vergessen"-Option rechts unten-->
            <div>
                <label for="loginPassword" class="block mb-1 font-medium">Passwort</label>
                <input 
                    id="loginPassword"
                    name="password"
                    type="password"
                    placeholder="Passwort eingeben"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2"
                >
                <div class="text-right mt-1">
                    <button 
                        type="button" 
                        id="forgotPasswordBtn" 
                        class="text-sm text-gray-600 hover:text-gray-800 transition transform hover:scale-105"
                    >
                        Passwort vergessen?
                    </button>
                </div>
            </div>

            <!-- Login-Button -->
            <button 
                type="submit"
                class="w-full bg-gray-800 text-white text-xl py-4 rounded-lg hover:bg-gray-900 transition transform hover:scale-105"
            >
                Login
            </button>
        </form>

        <!-- Untere Optionen -->
        <div class="flex flex-col items-center gap-4">
            <h2 class="text-xl font-bold text-center">Neu hier?</h1>
            <button class="w-full bg-gray-800 text-white text-xl py-4 mb-8 rounded-lg hover:bg-gray-900 transition transform hover:scale-105"><a href="register.php">Jetzt registrieren</a></button>
            <a href="index.php" class="text-gray-700 hover:text-gray-900 block">Ohne Anmeldung shoppen</a>
        </div>

        <div class="flex flex-col items-center gap-4 pt-8">
            <h2 class="text-xl font-bold text-center">Gibt es ein Problem?</h1>
            <button class="w-full bg-gray-800 text-white text-xl py-4 mb-8 rounded-lg hover:bg-gray-900 transition transform hover:scale-105"><a href="faq.php">Hilfebereich</a></button>
            
        </div>

    </section>


    <!-- Passwort-vergessen-Ansicht -->
    <section id="forgotView" class="hidden space-y-6 py-16">

        <h2 class="text-2xl font-bold text-center">Passwort zurücksetzen</h2>

        <form class="space-y-4">
            <div class="pb-6">
                <label for="resetEmail" class="block mb-1 font-medium">E-Mail-Adresse</label>
                <input 
                    id="resetEmail"
                    type="email"
                    placeholder="name@beispiel.de"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2"
                >
            </div>

            <button 
                type="submit"
                class="w-full bg-gray-800 text-white py-2 rounded-lg hover:bg-gray-900 transition"
            >
                Link anfordern
            </button>
        </form>

        <div class="text-center">
            <button 
                id="backToLogin" 
                class="text-gray-600 hover:text-gray-800"
            >
                Zurück zum Login
            </button>
        </div>

        <!-- Untere Optionen -->
        <div class="flex flex-col items-center gap-4">
            <h2 class="text-xl font-bold text-center">Neu hier?</h1>
            <button class="w-full bg-gray-800 text-white text-xl py-4 mb-8 rounded-lg hover:bg-gray-900 transition transform hover:scale-105"><a href="register.php">Jetzt registrieren</a></button>
            <a href="index.php" class="text-gray-700 hover:text-gray-900 block">Ohne Anmeldung shoppen</a>
        </div>

        <div class="flex flex-col items-center gap-4 pt-8">
            <h2 class="text-xl font-bold text-center">Gibt es ein Problem?</h1>
            <button class="w-full bg-gray-800 text-white text-xl py-4 mb-8 rounded-lg hover:bg-gray-900 transition transform hover:scale-105"><a href="faq.php">Hilfebereich</a></button>
            
        </div>
    </section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

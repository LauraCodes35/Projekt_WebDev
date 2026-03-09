<?php
// Stellt sicher, dass session_start nicht doppelt ausgeführt wird
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Falls $page nicht gesetzt wurde → Standard: shop
// (Default noch redundant, kann aber bei Erweiterung nützlich werden)
if (!isset($page)) {
    $page = "shop";
}

// Prüft, ob ein Nutzer eingeloggt ist
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn
    ? htmlspecialchars($_SESSION['name'] ?? $_SESSION['email'] ?? 'Konto')
    : null;
$userRole = $isLoggedIn ? $_SESSION['role'] : null;

// CHECKOUT-HEADER
if ($page === "checkout"): ?>

<header class="relative bg-white shadow">
    <div class="mx-auto max-w-screen-xl px-4 py-6 flex items-center justify-center">

        <!-- Logo -->
        <div class="flex-none text-center w-auto">
            <a href="index.php">
                <h1 class="text-2xl sm:text-3xl font-bold transition transform hover:scale-110">
                    MyShop
                </h1>
            </a>
        </div>

        <!-- Hilfe -->
        <div class="absolute top-8 right-8 text-xl">
            <a href="faq.php" class="text-gray-600 hover:text-gray-800 transition">Hilfe</a>
        </div>

    </div>
</header>

<?php return; endif; ?>

<?php
// ADMIN-HEADER
if ($page === "admin"): ?>

<header class="bg-white shadow">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex justify-end">

        <?php if ($isLoggedIn): ?>
            <!-- Logout über BASE_URL -->
            <form action="<?php echo BASE_URL; ?>/actions/logout.php" method="post">
                <button class="text-gray-600 hover:text-gray-800 transition text-lg">
                    Logout
                </button>
            </form>
        <?php endif; ?>

    </div>
</header>

<?php return; endif; ?>

<?php
// STANDARD-SHOP-HEADER
?>

<header class="relative bg-white shadow">
    <div class="mx-auto max-w-screen-xl px-4 py-6 flex items-center">

        <!-- Linke Navigation (Desktop) -->
        <nav class="flex-1 hidden sm:block">
            <ul class="flex gap-6">
                <li>
                    <a href="products.php?category=clothing"
                       class="inline-block transition transform hover:scale-110 text-base sm:text-lg">
                        Kleidung
                    </a>
                </li>
                <li>
                    <a href="products.php?category=accessories"
                       class="inline-block transition transform hover:scale-110 text-base sm:text-lg">
                        Accessoires
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Mobile Menübutton -->
        <button id="menuToggle" class="sm:hidden inline-block mr-4 transition transform hover:scale-110">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <!-- Logo -->
        <div class="flex-none text-center w-auto">
            <a href="index.php">
                <h1 class="text-2xl sm:text-3xl font-bold inline-block transition transform hover:scale-110">
                    MyShop
                </h1>
            </a>
        </div>

        <!-- Rechte Navigation -->
        <nav class="flex-1 flex justify-end items-center">

            <!-- Suchsymbol + Suchfeld -->
            <div class="relative">
                <button id="searchToggle" class="inline-block p-2 transition hover:scale-110 text-gray-700 hover:text-gray-900">
                    <svg class="w-6 h-6" viewBox="0 0 32 32" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:sketch="http://www.bohemiancoding.com/sketch/ns" fill="currentColor"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <title>search</title> <desc>Created with Sketch Beta.</desc> <defs> </defs> <g id="Page-1" stroke="none" stroke-width="1" fill="currentColor" fill-rule="evenodd" sketch:type="MSPage"> <g id="Icon-Set" sketch:type="MSLayerGroup" transform="translate(-256.000000, -1139.000000)" fill="#000000"> <path d="M269.46,1163.45 C263.17,1163.45 258.071,1158.44 258.071,1152.25 C258.071,1146.06 263.17,1141.04 269.46,1141.04 C275.75,1141.04 280.85,1146.06 280.85,1152.25 C280.85,1158.44 275.75,1163.45 269.46,1163.45 L269.46,1163.45 Z M287.688,1169.25 L279.429,1161.12 C281.591,1158.77 282.92,1155.67 282.92,1152.25 C282.92,1144.93 276.894,1139 269.46,1139 C262.026,1139 256,1144.93 256,1152.25 C256,1159.56 262.026,1165.49 269.46,1165.49 C272.672,1165.49 275.618,1164.38 277.932,1162.53 L286.224,1170.69 C286.629,1171.09 287.284,1171.09 287.688,1170.69 C288.093,1170.3 288.093,1169.65 287.688,1169.25 L287.688,1169.25 Z" id="search" sketch:type="MSShapeGroup"> </path> </g> </g> </g></svg>
                </button>

                <input id="searchBar"
                       type="text"
                       placeholder="Suche…"
                       class="hidden absolute right-0 top-full border border-gray-300 rounded-lg px-3 py-1 w-48 bg-white shadow z-50">
            </div>

            <!-- Icon rechts -->
            <div class="flex gap-4 ml-4 items-center">

                <!-- Kundenkonto -->
                <?php if ($isLoggedIn): ?>
                    <a href="customer_view.php" class="inline-block p-2 hover:scale-110 text-gray-700 hover:text-gray-900" title="Hallo, <?php echo $userName; ?>!">
                        <svg class="w-6 h-6" viewBox="0 0 20 20" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <title>profile [#1341]</title> <desc>Created with Sketch.</desc> <defs> </defs> <g id="Page-1" stroke="none" stroke-width="1" fill="currentColor" fill-rule="evenodd"> <g id="Dribbble-Light-Preview" transform="translate(-180.000000, -2159.000000)" fill="currentColor"> <g id="icons" transform="translate(56.000000, 160.000000)"> <path d="M134,2008.99998 C131.783496,2008.99998 129.980955,2007.20598 129.980955,2004.99998 C129.980955,2002.79398 131.783496,2000.99998 134,2000.99998 C136.216504,2000.99998 138.019045,2002.79398 138.019045,2004.99998 C138.019045,2007.20598 136.216504,2008.99998 134,2008.99998 M137.775893,2009.67298 C139.370449,2008.39598 140.299854,2006.33098 139.958235,2004.06998 C139.561354,2001.44698 137.368965,1999.34798 134.722423,1999.04198 C131.070116,1998.61898 127.971432,2001.44898 127.971432,2004.99998 C127.971432,2006.88998 128.851603,2008.57398 130.224107,2009.67298 C126.852128,2010.93398 124.390463,2013.89498 124.004634,2017.89098 C123.948368,2018.48198 124.411563,2018.99998 125.008391,2018.99998 C125.519814,2018.99998 125.955881,2018.61598 126.001095,2018.10898 C126.404004,2013.64598 129.837274,2010.99998 134,2010.99998 C138.162726,2010.99998 141.595996,2013.64598 141.998905,2018.10898 C142.044119,2018.61598 142.480186,2018.99998 142.991609,2018.99998 C143.588437,2018.99998 144.051632,2018.48198 143.995366,2017.89098 C143.609537,2013.89498 141.147872,2010.93398 137.775893,2009.67298" id="profile-[#1341]"> </path> </g> </g> </g> </g></svg>
                    </a>

                <?php else: ?>
                    <a href="login.php" class="inline-block p-2 hover:scale-110 text-gray-700 hover:text-gray-900" title="Kundenkonto">
                        <svg class="w-6 h-6" viewBox="0 0 20 20" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="currentColor"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <title>profile [#1341]</title> <desc>Created with Sketch.</desc> <defs> </defs> <g id="Page-1" stroke="none" stroke-width="1" fill="currentColor" fill-rule="evenodd"> <g id="Dribbble-Light-Preview" transform="translate(-180.000000, -2159.000000)" fill="currentColor"> <g id="icons" transform="translate(56.000000, 160.000000)"> <path d="M134,2008.99998 C131.783496,2008.99998 129.980955,2007.20598 129.980955,2004.99998 C129.980955,2002.79398 131.783496,2000.99998 134,2000.99998 C136.216504,2000.99998 138.019045,2002.79398 138.019045,2004.99998 C138.019045,2007.20598 136.216504,2008.99998 134,2008.99998 M137.775893,2009.67298 C139.370449,2008.39598 140.299854,2006.33098 139.958235,2004.06998 C139.561354,2001.44698 137.368965,1999.34798 134.722423,1999.04198 C131.070116,1998.61898 127.971432,2001.44898 127.971432,2004.99998 C127.971432,2006.88998 128.851603,2008.57398 130.224107,2009.67298 C126.852128,2010.93398 124.390463,2013.89498 124.004634,2017.89098 C123.948368,2018.48198 124.411563,2018.99998 125.008391,2018.99998 C125.519814,2018.99998 125.955881,2018.61598 126.001095,2018.10898 C126.404004,2013.64598 129.837274,2010.99998 134,2010.99998 C138.162726,2010.99998 141.595996,2013.64598 141.998905,2018.10898 C142.044119,2018.61598 142.480186,2018.99998 142.991609,2018.99998 C143.588437,2018.99998 144.051632,2018.48198 143.995366,2017.89098 C143.609537,2013.89498 141.147872,2010.93398 137.775893,2009.67298" id="profile-[#1341]"> </path> </g> </g> </g> </g></svg>
                    </a>
                <?php endif; ?>

                <!-- Warenkorb -->
                <a href="warenkorb.php" class="inline-block p-2 hover:scale-110 text-gray-700 hover:text-gray-900" title="Warenkorb">
                    <svg class="w-6 h-6" viewBox="0 0 20 20" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="currentColor"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <title>shopping_cart [#1135]</title> <desc>Created with Sketch.</desc> <defs> </defs> <g id="Page-1" stroke="none" stroke-width="1" fill="currentColor" fill-rule="evenodd"> <g id="Dribbble-Light-Preview" transform="translate(-220.000000, -3119.000000)" fill="currentColor"> <g id="icons" transform="translate(56.000000, 160.000000)"> <path d="M180.846448,2977 L167.153448,2977 C166.544448,2977 166.077448,2976.461 166.163448,2975.859 L167.306448,2967.859 C167.376448,2967.366 167.798448,2967 168.296448,2967 L168.999448,2967 L168.999448,2969 C168.999448,2969.552 169.447448,2970 169.999448,2970 C170.552448,2970 170.999448,2969.552 170.999448,2969 L170.999448,2967 L176.999448,2967 L176.999448,2969 C176.999448,2969.552 177.447448,2970 177.999448,2970 C178.552448,2970 178.999448,2969.552 178.999448,2969 L178.999448,2967 L179.703448,2967 C180.201448,2967 180.623448,2967.366 180.693448,2967.859 L181.836448,2975.859 C181.922448,2976.461 181.455448,2977 180.846448,2977 L180.846448,2977 Z M170.999448,2964 C170.999448,2962.346 172.345448,2961 173.999448,2961 C175.654448,2961 176.999448,2962 176.999448,2964 L176.999448,2965 L170.999448,2965 L170.999448,2964 Z M183.979448,2976.717 L182.550448,2966.717 C182.410448,2965.732 181.566448,2965 180.570448,2965 L178.999448,2965 L178.999448,2964 C178.999448,2961 176.756448,2959 173.999448,2959 C171.243448,2959 168.999448,2961.243 168.999448,2964 L168.999448,2965 L167.734448,2965 C166.739448,2965 165.589448,2965.732 165.448448,2966.717 L164.020448,2976.717 C163.848448,2977.922 164.783448,2979 166.000448,2979 L181.999448,2979 C183.216448,2979 184.151448,2977.922 183.979448,2976.717 L183.979448,2976.717 Z" id="shopping_cart-[#1135]"> </path> </g> </g> </g> </g></svg>
                </a>

            </div>
        </nav>
    </div>
</header>

<!-- Mobile Dropdown -->
<nav id="dropdownMenu"
     class="sm:hidden w-full border-t border-gray-200 bg-white px-4 py-6 hidden">
    <ul class="flex flex-row gap-4 text-lg justify-center">
        <li>
            <a href="products.php?category=clothing"
               class="inline-block bg-white border border-gray-300 rounded p-6 shadow-sm 
                      transition transform hover:scale-110 hover:shadow-md text-gray-700">
                Kleidung
            </a>
        </li>
        <li>
            <a href="products.php?category=accessories"
               class="inline-block bg-white border border-gray-300 rounded p-6 shadow-sm 
                      transition transform hover:scale-110 hover:shadow-md text-gray-700">
                Accessoires
            </a>
        </li>
    </ul>
</nav>

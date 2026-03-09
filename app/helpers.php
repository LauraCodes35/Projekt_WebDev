<?php
//DATENBANK - später evtl. app/db_helpers.php
function db(): SQLite3 {
    static $db = null;
    if ($db instanceof SQLite3) return $db;

    $db = new SQLite3(DB_PATH);
    $db->enableExceptions(true);
    $db->exec('PRAGMA foreign_keys = ON;');
    return $db;
}

// ADMIN-BEREICH - später evtl. app/admin_helpers.php oder app/auth.php
// Bildansicht bedingt aus Produkt- oder Farbentabelle holen
function getProductImage($db, $productId) {
    // 1. Versuche Farben zu holen
    $stmt = $db->prepare("
        SELECT image_url 
        FROM product_colors 
        WHERE product_id = :pid 
        LIMIT 1
    ");
    $stmt->bindValue(':pid', $productId, SQLITE3_INTEGER);
    $result = $stmt->execute();

    $row = $result->fetchArray(SQLITE3_ASSOC);

    if ($row && !empty($row['image_url'])) {
        return $row['image_url'];
    }

    // 2. Falls keine Farbe existiert → Bild aus products nehmen
    $stmt2 = $db->prepare("
        SELECT image_url 
        FROM products 
        WHERE id = :pid
        LIMIT 1
    ");
    $stmt2->bindValue(':pid', $productId, SQLITE3_INTEGER);
    $result2 = $stmt2->execute();
    $row2 = $result2->fetchArray(SQLITE3_ASSOC);

    return $row2['image_url'] ?? 'assets/img/placeholder.png';
}

// Zugriffsschutz für Admin-Bereich (Flash Error evtl später in app/flash_helpers.php)
function flash_set(string $key, string $message): void {
    $_SESSION['flash'][$key] = $message;
}

function flash_get(string $key): ?string {
    if (empty($_SESSION['flash'][$key])) return null;
    $msg = (string)$_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $msg;
}
function flash_error(string $message): void {
    flash_set('error', $message);
}

function flash_success(string $message): void {
    flash_set('success', $message);
}

function require_admin(): void {
    if (!isset($_SESSION['user_id'])) {
        flash_error('Bitte melde dich an, um diesen Bereich zu nutzen.');
        redirect_to(BASE_URL . '/login.php');
    }

    if (($_SESSION['role'] ?? null) !== 'admin') {
        flash_error('Du hast keine Berechtigung für diesen Bereich.');
        redirect_to(BASE_URL . '/index.php');
    }
}

//PRODUKTFUNKTIONEN - später evtl. app/product_helpers.php
function fetch_product_card(SQLite3 $db, int $productId): ?array {
    $stmt = $db->prepare("
        SELECT
            p.id,
            p.name,
            COALESCE(
                (SELECT pc.image_url
                 FROM product_colors pc
                 WHERE pc.product_id = p.id AND pc.image_url IS NOT NULL AND pc.image_url != ''
                 LIMIT 1),
                NULLIF(p.image_url, ''),
                'assets/img/placeholder.png'
            ) AS image_url
        FROM products p
        WHERE p.id = :id
        LIMIT 1
    ");
    $stmt->bindValue(':id', $productId, SQLITE3_INTEGER);
    $row = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
    return $row ?: null;
}

function fetch_random_product_card_by_status(SQLite3 $db, string $status): ?array {
    $stmt = $db->prepare("
        SELECT
            p.id,
            p.name,
            COALESCE(
                (SELECT pc.image_url
                 FROM product_colors pc
                 WHERE pc.product_id = p.id AND pc.image_url IS NOT NULL AND pc.image_url != ''
                 LIMIT 1),
                NULLIF(p.image_url, ''),
                'assets/img/placeholder.png'
            ) AS image_url
        FROM products p
        WHERE p.special_status = :status
        ORDER BY RANDOM()
        LIMIT 1
    ");
    $stmt->bindValue(':status', $status, SQLITE3_TEXT);
    $row = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
    return $row ?: null;
}

function fetch_product_cards_query(SQLite3 $db, string $whereSQL, string $orderSQL, int $limit = 0): array {
    $limitSQL = $limit > 0 ? "LIMIT " . (int)$limit : "";

    $sql = "
        SELECT
            p.id,
            p.name,
            p.price,
            COALESCE(
                (SELECT pc.image_url
                 FROM product_colors pc
                 WHERE pc.product_id = p.id AND pc.image_url IS NOT NULL AND pc.image_url != ''
                 LIMIT 1),
                NULLIF(p.image_url, ''),
                'assets/img/placeholder.png'
            ) AS image_url
        FROM products p
        WHERE $whereSQL
        $orderSQL
        $limitSQL
    ";

    $res = $db->query($sql);
    $items = [];
    while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
        $items[] = $row;
    }
    return $items;
}
function fetch_random_product_cards(SQLite3 $db, int $limit = 2): array {
    $limit = max(1, min(50, $limit));
    return fetch_product_cards_query($db, "1=1", "ORDER BY RANDOM()", $limit);
}

// Kategorie-Filter holen und auflösen
function get_all_category_ids(SQLite3 $db, int $rootId): array {
    $ids = [$rootId];

    $stmt = $db->prepare("SELECT category_id FROM categories WHERE parent_id = :pid");
    $stmt->bindValue(':pid', $rootId, SQLITE3_INTEGER);
    $res = $stmt->execute();

    while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
        $childId = (int)$row['category_id'];
        $ids = array_merge($ids, get_all_category_ids($db, $childId));
    }

    return $ids;
}
function resolve_product_filter_category_ids(SQLite3 $db, ?int $baseCategoryId, string $gender, string $type): ?array {
    // 1) Basis
    $finalIds = null;

    if ($baseCategoryId) {
        $finalIds = get_all_category_ids($db, $baseCategoryId);
    }

    // 2) Gender
    if ($gender !== 'all') {
        $genderPrefixMap = [
            'women' => 'Damen',
            'men'   => 'Herren',
            'kids'  => 'Kinder',
        ];

        if (isset($genderPrefixMap[$gender])) {
            $prefix = $genderPrefixMap[$gender];

            $stmt = $db->prepare("
                SELECT category_id
                FROM categories
                WHERE name LIKE :pattern
            ");
            $stmt->bindValue(':pattern', SQLite3::escapeString($prefix) . '%', SQLITE3_TEXT);
            $res = $stmt->execute();

            $genderIds = [];
            while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
                $rootId = (int)$row['category_id'];
                $genderIds = array_merge($genderIds, get_all_category_ids($db, $rootId));
            }
            $genderIds = array_values(array_unique($genderIds));

            $finalIds = ($finalIds === null)
                ? $genderIds
                : array_values(array_intersect($finalIds, $genderIds));
        }
    }

    // 3) Typ
    if ($type !== 'all') {
        $typePrefixMap = [
            'shirts'  => 'Shirts',
            'hosen'   => 'Hosen',
            'kleider' => 'Kleider',
            'schuhe'  => 'Schuhe',
            'brillen' => 'Brillen',
            'guertel' => 'Gürtel',
        ];

        if (isset($typePrefixMap[$type])) {
            $prefix = $typePrefixMap[$type];

            $stmt = $db->prepare("
                SELECT category_id
                FROM categories
                WHERE name LIKE :pattern
            ");
            $stmt->bindValue(':pattern', '%' . SQLite3::escapeString($prefix) . '%', SQLITE3_TEXT);
            $res = $stmt->execute();

            $typeIds = [];
            while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
                $rootId = (int)$row['category_id'];
                $typeIds = array_merge($typeIds, get_all_category_ids($db, $rootId));
            }
            $typeIds = array_values(array_unique($typeIds));

            $finalIds = ($finalIds === null)
                ? $typeIds
                : array_values(array_intersect($finalIds, $typeIds));
        }
    }

    // null = keine Filter gesetzt (=> alle Kategorien zulassen)
    // []   = Filter gesetzt, aber keine Treffer (=> keine Produkte)
    return $finalIds;
}

// Produktkarten mit Filter und Sortierung holen
function fetch_product_cards(SQLite3 $db, ?array $categoryIds, string $orderSQL): array {
    if (is_array($categoryIds) && count($categoryIds) > 0) {
        $catIdList = implode(',', array_map('intval', $categoryIds));
        $where = "p.category_id IN ($catIdList)";
    } elseif ($categoryIds === null) {
        $where = "1=1";
    } else {
        $where = "0=1";
    }

    return fetch_product_cards_query($db, $where, $orderSQL, 0);
}

//Produktdetails - später evtl. app/product_details_helpers.php oder in product_helpers.php
function fetch_product_by_id(SQLite3 $db, int $id): ?array {
    $stmt = $db->prepare("
        SELECT id, category_id, product_number, name, price, description, status,
               stock_quantity, special_status, image_url
        FROM products
        WHERE id = :id
        LIMIT 1
    ");
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $row = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
    return $row ?: null;
}
function fetch_product_colors(SQLite3 $db, int $productId): array {
    $stmt = $db->prepare("
        SELECT color_name, color_hex, image_url
        FROM product_colors
        WHERE product_id = :id
    ");
    $stmt->bindValue(':id', $productId, SQLITE3_INTEGER);
    $res = $stmt->execute();

    $colors = [];
    while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
        $colors[] = $row;
    }
    return $colors;
}
function resolve_main_image_url(array $product, array $colors): string {
    if (!empty($colors) && !empty($colors[0]['image_url'])) {
        return (string)$colors[0]['image_url'];
    }
    if (!empty($product['image_url'])) {
        return (string)$product['image_url'];
    }
    return 'assets/img/placeholder.png';
}
function require_int_get(string $key): ?int {
    $v = $_GET[$key] ?? null;
    if ($v === null) return null;
    if (!is_numeric($v)) return null;
    $i = (int)$v;
    return $i > 0 ? $i : null;
}

//WARENKORB und damit verwandte Funktionen - später evtl. app/cart_helpers.php
function cart_products(SQLite3 $db): array {
    $cart = $_SESSION['cart'] ?? [];
    if (empty($cart)) return [];

    $products = [];

    foreach ($cart as $productId => $item) {
        $stmt = $db->prepare("SELECT id, name, price, image_url FROM products WHERE id = :id");
        $stmt->bindValue(':id', (int)$productId, SQLITE3_INTEGER);
        $p = $stmt->execute()->fetchArray(SQLITE3_ASSOC);

        if (!$p) continue;

        $p['quantity'] = (int)($item['quantity'] ?? 1);
        $p['color']    = $item['color'] ?? null;
        $p['size']     = $item['size'] ?? null;

        // Variantenbild bevorzugen, falls products.image_url leer
        if ((empty($p['image_url']) || $p['image_url'] === null) && !empty($p['color'])) {
            $stmtColor = $db->prepare("
                SELECT image_url
                FROM product_colors
                WHERE product_id = :pid AND color_name = :cname
                LIMIT 1
            ");
            $stmtColor->bindValue(':pid', (int)$productId, SQLITE3_INTEGER);
            $stmtColor->bindValue(':cname', (string)$p['color'], SQLITE3_TEXT);
            $rowColor = $stmtColor->execute()->fetchArray(SQLITE3_ASSOC);

            if (!empty($rowColor['image_url'])) {
                $p['image_url'] = $rowColor['image_url'];
            }
        }

        $products[] = $p;
    }

    return $products;
 }
 // Zwischensumme im Warenkorb
function compute_totals_from_cart(SQLite3 $db, array $cart, float $shipping = 4.90): array {
    $items = [];
    $subtotal = 0.0;

    foreach ($cart as $productId => $item) {
        $stmt = $db->prepare("SELECT id, price FROM products WHERE id = :id");
        $stmt->bindValue(':id', (int)$productId, SQLITE3_INTEGER);
        $p = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
        if (!$p) continue;

        $qty   = (int)($item['quantity'] ?? 1);
        $price = (float)$p['price'];
        $line  = $price * $qty;

        $subtotal += $line;
        $items[] = ['id' => (int)$p['id'], 'qty' => $qty, 'price' => $price];
    }

    $total = $subtotal + $shipping;

    return [
        'items'    => $items,
        'subtotal' => $subtotal,
        'shipping' => $shipping,
        'total'    => $total,
    ];
}

//USER/SESSION/AUTH Funktionen - später evtl. app/user_helpers.php
function current_user_data(SQLite3 $db): array
    {
        if (empty($_SESSION['user_id'])) return [];

        $stmt = $db->prepare("
            SELECT first_name, last_name, email, street, zip, city, phone
            FROM users
            WHERE user_id = :id
            LIMIT 1
        ");
        $stmt->bindValue(':id', (int)$_SESSION['user_id'], SQLITE3_INTEGER);
        return $stmt->execute()->fetchArray(SQLITE3_ASSOC) ?: [];
    }


function clean_string($v): string {
    return trim((string)$v);
}

function normalize_email(string $email): string {
    return strtolower(trim($email));
}

function validate_registration(array $data): string {
    $email = $data['email'] ?? '';
    $pw    = $data['password'] ?? '';
    $pw2   = $data['password_confirm'] ?? '';

    $termsAccepted = !empty($data['terms']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Bitte eine gültige E-Mail-Adresse eingeben.';
    }
    if (strlen($pw) < 8) {
        return 'Das Passwort muss mindestens 8 Zeichen lang sein.';
    }
    if ($pw !== $pw2) {
        return 'Die Passwörter stimmen nicht überein.';
    }
    if (!$termsAccepted) {
        return 'Bitte AGB und Datenschutzerklärung akzeptieren.';
    }
    return ''; // kein Fehler
}

function user_email_exists(SQLite3 $db, string $email): bool {
    $check = $db->prepare("SELECT 1 FROM users WHERE email = :email LIMIT 1");
    $check->bindValue(':email', $email, SQLITE3_TEXT);
    $row = $check->execute()->fetchArray(SQLITE3_NUM);
    return (bool)$row;
}

function generate_next_customer_number(SQLite3 $db): string {
    $next = $db->prepare("
        SELECT COALESCE(
            MAX(CAST(SUBSTR(customer_number, 2) AS INTEGER)),
            0
        ) + 1 AS next_nr
        FROM users
        WHERE customer_number IS NOT NULL
    ");
    $row = $next->execute()->fetchArray(SQLITE3_ASSOC);
    $nr = isset($row['next_nr']) ? (int)$row['next_nr'] : 1;
    return 'K' . str_pad($nr, 5, '0', STR_PAD_LEFT);
}

//Legt einen Customer an und gibt die neue user_id zurück.
function create_customer(SQLite3 $db, array $data): int {
    $stmt = $db->prepare("
        INSERT INTO users (
            email, password_hash, role,
            first_name, last_name, customer_number,
            street, zip, city,
            phone, birthdate,
            country
        ) VALUES (
            :email, :hash, 'customer',
            :first_name, :last_name, :customer_number,
            :street, :zip, :city,
            :phone, :birthdate,
            :country
        )
    ");

    $stmt->bindValue(':email', $data['email'], SQLITE3_TEXT);
    $stmt->bindValue(':hash',  $data['hash'],  SQLITE3_TEXT);
    $stmt->bindValue(':customer_number', $data['customer_number'], SQLITE3_TEXT);

    $stmt->bindValue(':first_name', $data['first_name'], SQLITE3_TEXT);
    $stmt->bindValue(':last_name',  $data['last_name'],  SQLITE3_TEXT);
    $stmt->bindValue(':street',     $data['street'],     SQLITE3_TEXT);
    $stmt->bindValue(':zip',        $data['zip'],        SQLITE3_TEXT);
    $stmt->bindValue(':city',       $data['city'],       SQLITE3_TEXT);
    $stmt->bindValue(':phone',      $data['phone'],      SQLITE3_TEXT);
    $stmt->bindValue(':birthdate',  $data['birthdate'],  SQLITE3_TEXT);
    $stmt->bindValue(':country',    $data['country'],    SQLITE3_TEXT);

    $stmt->execute();
    return (int)$db->lastInsertRowID();
}

function login_user_session(int $userId, string $role, string $email, string $displayName): void {
    $_SESSION['user_id'] = $userId;
    $_SESSION['role']    = $role;
    $_SESSION['name']    = ($displayName !== '' ? $displayName : $email);
    $_SESSION['email']   = $email;
}

function redirect_to(string $url): void {
    header("Location: " . $url);
    exit;
}

function build_return_url(?string $return, ?string $step): ?string {
    if (!$return) return null;

    $target = $return;
    if ($step) {
        $target .= (str_contains($target, '?') ? '&' : '?') . 'step=' . urlencode($step);
    }
    return $target;
}

function find_user_by_email(SQLite3 $db, string $email): ?array {
    $stmt = $db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
    $stmt->bindValue(':email', $email, SQLITE3_TEXT);
    $res = $stmt->execute();
    $user = $res->fetchArray(SQLITE3_ASSOC);
    return $user ?: null;
}

// Regeneriert Session-ID, leert Session sauber und stellt den Warenkorb wieder her.
function regenerate_session_keep_cart(): void {
    $cart = $_SESSION['cart'] ?? [];
    session_regenerate_id(true);
    $_SESSION = [];
    $_SESSION['cart'] = $cart;
}

// Gibt den Anzeigenamen des Nutzers zurück (Vorname oder E-Mail)
function user_display_name(array $user): string {
    $first = trim((string)($user['first_name'] ?? ''));
    $email = trim((string)($user['email'] ?? ''));
    return $first !== '' ? $first : $email;
}

//Unterbinden von Open Redirects in Login-Weiterleitungen
function safe_return_target($return, string $default = 'index.php'): string {
    if (!is_string($return)) return $default;

    $return = trim($return);
    if ($return === '') return $default;

    // Blocke protocol-relative, schemes, backslashes, Nullbyte
    if (str_starts_with($return, '//')) return $default;
    if (preg_match('~^[a-z][a-z0-9+.-]*:~i', $return)) return $default;
    if (str_contains($return, '\\') || str_contains($return, "\0")) return $default;

    // Nur .php Pfade erlauben (relativ oder /Projekt_Webentwicklung/relativ)
    $ok =
        preg_match('~^[a-z0-9/_-]+\.php(\?.*)?$~i', $return) ||
        preg_match('~^/Projekt_Webentwicklung/[a-z0-9/_-]+\.php(\?.*)?$~i', $return);

    return $ok ? $return : $default;
}
?> 
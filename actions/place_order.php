<?php
require __DIR__ . '/../app/bootstrap.php';

$db = db();

// 1) Basisdaten aus Session / Checkout
$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) { echo "ERR:Cart empty"; exit; }

// customer_id (nur wenn eingeloggt)
$customerId = $_SESSION['user_id'] ?? null;

// Address: aus Formular (egal ob guest oder user)
$first   = trim($_POST['firstname'] ?? '');
$last    = trim($_POST['lastname'] ?? '');
$street  = trim($_POST['street'] ?? '');
$zip     = trim($_POST['zip'] ?? '');
$city    = trim($_POST['city'] ?? '');
$country = trim($_POST['country'] ?? 'Deutschland');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');

// Payment
$method = $_POST['payment_method'] ?? '';
$allowed = ['paypal','klarna','stripe','card'];
if (!in_array($method, $allowed, true)) { echo "ERR:Bad payment method"; exit; }

// Minimal-Validation
if ($first==='' || $last==='' || $street==='' || $zip==='' || $city==='' || $email==='') {
  echo "ERR:Missing address fields"; exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  echo "ERR:Invalid email"; exit;
}

// Payment-Status im MVP (weil kein echter Provider angebunden)
$status = 'pending'; 

try {
    $db->exec('BEGIN');

    // Summen neu berechnen 
    $products = [];
    $subtotal = 0.0;

    $calc = compute_totals_from_cart($db, $cart, 4.90);

    $products = $calc['items'];
    $subtotal = $calc['subtotal'];
    $shipping = $calc['shipping'];
    $total    = $calc['total'];

    if (empty($products)) {
        $db->exec('ROLLBACK');
        echo "ERR:No valid products";
        exit;
    }

    // 3) order_number erzeugen
    $orderNumber = 'MS-' . date('Ymd-His') . '-' . random_int(1000, 9999);

    // orders
    $stmt = $db->prepare("
        INSERT INTO orders (customer_id, order_number, order_amount, order_status)
        VALUES (:cid, :onum, :amount, :status)
    ");
    if ($customerId === null) {
        $stmt->bindValue(':cid', null, SQLITE3_NULL);
    } else {
        $stmt->bindValue(':cid', (int)$customerId, SQLITE3_INTEGER);
    }
    $stmt->bindValue(':onum', $orderNumber, SQLITE3_TEXT);
    $stmt->bindValue(':amount', (float)$total, SQLITE3_FLOAT);
    $stmt->bindValue(':status', 'open', SQLITE3_TEXT);
    $stmt->execute();

    $orderId = $db->lastInsertRowID();

    // order_addresses
    $stmt = $db->prepare("
        INSERT INTO order_addresses
        (order_id, first_name, last_name, street, zip, city, country, email, phone)
        VALUES
        (:oid, :fn, :ln, :street, :zip, :city, :country, :email, :phone)
    ");
    $stmt->bindValue(':oid', (int)$orderId, SQLITE3_INTEGER);
    $stmt->bindValue(':fn', $first, SQLITE3_TEXT);
    $stmt->bindValue(':ln', $last, SQLITE3_TEXT);
    $stmt->bindValue(':street', $street, SQLITE3_TEXT);
    $stmt->bindValue(':zip', $zip, SQLITE3_TEXT);
    $stmt->bindValue(':city', $city, SQLITE3_TEXT);
    $stmt->bindValue(':country', $country, SQLITE3_TEXT);
    $stmt->bindValue(':email', $email, SQLITE3_TEXT);
    if ($phone !== '') {
        $stmt->bindValue(':phone', $phone, SQLITE3_TEXT);
    } else {
        $stmt->bindValue(':phone', null, SQLITE3_NULL);
    }
    $stmt->execute();

    // order_items
    $stmtItem = $db->prepare("
        INSERT INTO order_items (order_id, product_id, quantity, price_per_unit)
        VALUES (:oid, :pid, :qty, :ppu)
    ");
    foreach ($products as $it) {
        $stmtItem->bindValue(':oid', (int)$orderId, SQLITE3_INTEGER);
        $stmtItem->bindValue(':pid', (int)$it['id'], SQLITE3_INTEGER);
        $stmtItem->bindValue(':qty', (int)$it['qty'], SQLITE3_INTEGER);
        $stmtItem->bindValue(':ppu', (float)$it['price'], SQLITE3_FLOAT);
        $stmtItem->execute();
    }

    // payments
    $stmt = $db->prepare("
        INSERT INTO payments (order_id, amount, method, status)
        VALUES (:oid, :amount, :method, :status)
    ");
    $stmt->bindValue(':oid', (int)$orderId, SQLITE3_INTEGER);
    $stmt->bindValue(':amount', (float)$total, SQLITE3_FLOAT);
    $stmt->bindValue(':method', $method, SQLITE3_TEXT);
    $stmt->bindValue(':status', $status, SQLITE3_TEXT);
    $stmt->execute();

    // optional: wenn payment success, order_status auf paid
    if ($status === 'success') {
        $stmt = $db->prepare("UPDATE orders SET order_status='paid' WHERE order_id=:oid");
        $stmt->bindValue(':oid', (int)$orderId, SQLITE3_INTEGER);
        $stmt->execute();
    }

    $db->exec('COMMIT');

    unset($_SESSION['cart']);
    echo "OK:$orderId:$orderNumber";
    exit;

} catch (Throwable $e) {
    try { $db->exec('ROLLBACK'); } catch (Throwable $ignored) {}
    echo "ERR:DB " . $e->getMessage();
    exit;
}
?>



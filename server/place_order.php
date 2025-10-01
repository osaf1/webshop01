<?php
session_start();
include('connection.php');

// 1. Check login
if(!isset($_SESSION['logged_in'])){
    header('Location: /checkout.php?message=please login/register to place an order');
    exit();
}

// 2. Check cart
if (empty($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    header('Location: /checkout.php?message=Cart is empty.');
    exit();
}

// 3. Check CSRF (if using token)
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    header('Location: /checkout.php?message=Invalid request.');
    exit();
}

// 4. Collect form data
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$city    = trim($_POST['city'] ?? '');
$address = trim($_POST['address'] ?? '');
$order_cost = $_SESSION['total'] ?? 0;
$order_status = "on_hold";
$user_id = $_SESSION['user_id'];
$order_date = date('Y-m-d H:i:s');

// 5. Insert into orders
$stmt = $conn->prepare("
    INSERT INTO orders 
    (order_cost, order_status, user_id, user_phone, user_city, user_address, order_date)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param('isiisss', $order_cost, $order_status, $user_id, $phone, $city, $address, $order_date);

if (!$stmt->execute()) {
    die("Order insert failed: " . $stmt->error);
}

$order_id = $stmt->insert_id;
$stmt->close();

// 6. Insert order items
$stmt1 = $conn->prepare("
    INSERT INTO order_items
    (order_id, product_id, product_name, product_image, product_price, product_quantity, user_id, order_date)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt1->bind_param('iissdiis', $order_id, $product_id, $product_name, $product_image, $product_price, $product_quantity, $user_id, $order_date);

foreach ($_SESSION['cart'] as $item) {
    $product_id       = (int)($item['product_id'] ?? 0);
    $product_name     = $item['product_name'] ?? '';
    $product_image    = $item['product_image'] ?? ($item['product_image1'] ?? '');
    $product_price    = (float)($item['product_price'] ?? 0);
    $product_quantity = (int)($item['product_quantity'] ?? 1);

    if (!$stmt1->execute()) {
        die("Item insert failed: " . $stmt1->error);
    }
}

$stmt1->close();

// 7. Redirect to payment
header('Location:payment.php?order_status=order placed successfully');
exit();
?>

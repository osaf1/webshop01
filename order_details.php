<?php
/* not paid shipped delivered */
include('server/connection.php');

$order_details = null;
$order_status = null; // initialize to avoid undefined variable notice

// Check if order_id is passed (POST or GET – use whichever you are sending)
if (isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];
    $order_status = $_POST['order_status'];
} elseif (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];
}

if (!empty($order_id)) {
    // Get order details
    $stmt = $conn->prepare("
        SELECT p.product_name, p.product_image1, oi.product_price, oi.product_quantity
        FROM order_items oi
        JOIN products p ON oi.product_id = p.product_id
        WHERE oi.order_id = ?
    ");
    $stmt->bind_param('i', $order_id);
    $stmt->execute();
    $order_details = $stmt->get_result();

    $order_total_price = calculateTotalOrderPrice($order_details);
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (isset($order_total_price)) {
        $_SESSION['total'] = $order_total_price;
    }
    
    if (!isset($_SESSION['payment_token'])) {
        $_SESSION['payment_token'] = bin2hex(random_bytes(32));
    }

    // Reset pointer for foreach loop later
    $stmt->execute();
    $order_details = $stmt->get_result();

    // Get order status from orders table
    $stmt2 = $conn->prepare("SELECT order_status FROM orders WHERE order_id = ?");
    $stmt2->bind_param('i', $order_id);
    $stmt2->execute();
    $result = $stmt2->get_result();
    if ($row = $result->fetch_assoc()) {
        $order_status = strtolower($row['order_status']); // normalize to lowercase
    }
}




function calculateTotalOrderPrice($order_details){
    $total = 0;
    foreach($order_details as $row){
        $product_price = $row['product_price'];
        $product_quantity = $row['product_quantity'];
        $total += ($product_price * $product_quantity);
    }
    return $total;
}


?>

<?php include('layouts/header.php'); ?>

<!----orders details-->
<section id="orders" class="orders container my-5 py-3">
    <div class="container mt-5">
        <h2 class="font-weight-bold text-center">Your Orders</h2>
        <hr class="mx-auto">
    </div>

    <table class="orders-table mx-auto">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($order_details && $order_details->num_rows > 0): ?>
                <?php foreach($order_details as $row): ?>
                    <tr>
                        <td>
                            <div class="orders-product">
                                <img src="assets/imgs/<?php echo htmlspecialchars($row['product_image1']); ?>" />
                                <p><?php echo htmlspecialchars($row['product_name']); ?></p>
                            </div>
                        </td>
                        <td><?php echo htmlspecialchars($row['product_price']); ?></td>
                        <td><?php echo htmlspecialchars($row['product_quantity']); ?></td>
                    </tr>
                <?php endforeach;  ?>
            <?php else: ?>
                <tr>
                    <td colspan="3">No items found for this order.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

<?php if ($order_status === "on_hold") { ?>

    <form style="float:right;" method="post" action="server/payment.php">

        <input type="hidden" name="order_total_price" value="<?php echo htmlspecialchars($order_total_price); ?>"/>
        <input type="hidden" name="order_status" value="<?php echo htmlspecialchars($order_status); ?>"/>
        <input type="hidden" name="payment_token" value="<?php echo $_SESSION['payment_token']; ?>"/>
        <input type="submit" name="order_pay_btn" class="btn btn-primary" value="Pay Now"/>
    </form>
<?php } ?>

</section>




<?php include('layouts/footer.php'); ?>

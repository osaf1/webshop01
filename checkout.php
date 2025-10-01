<?php
session_start();

// Generate CSRF token if not already set
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// If cart is empty, send back to index.php
if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

include('layouts/header.php');
?>

<!---checkout-->
<section class="my-5 py-5">
  <div class="container text-center mt-3 pt-5">
    <h2 class="form-weight-bold">Check Out</h2>
    <hr class="mx-auto">
  </div>
  <div class="mx-auto container">

    <!-- Error message (if any) -->
    <p class="text-center" style="color: red;">
      <?php if (isset($_GET['message'])) { echo htmlspecialchars($_GET['message']); } ?>
    </p>
    <?php if (isset($_GET['message'])) { ?>
      <a href="login.php" class="btn btn-primary">Login</a>
    <?php } ?>

    <!-- Single form with CSRF protection -->
    <form action="server/place_order.php" method="POST">
      <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

      <div class="form-group checkout-small-element">
        <label>Name</label>
        <input type="text" class="form-control" id="checkout-name" name="name" placeholder="Name" required />
      </div>
      
      <div class="form-group checkout-small-element">
        <label>Email</label>
        <input type="email" class="form-control" id="checkout-email" name="email" placeholder="Email" required />
      </div>
      
      <div class="form-group checkout-small-element">
        <label>Phone</label>
        <input type="tel" class="form-control" id="checkout-phone" name="phone" placeholder="Phone" required />
      </div>
      
      <div class="form-group checkout-small-element">
        <label>City</label>
        <input type="text" class="form-control" id="checkout-city" name="city" placeholder="City" required />
      </div>
      
      <div class="form-group checkout-large-element">
        <label>Address</label>
        <input type="text" class="form-control" id="checkout-address" name="address" placeholder="Address" required />
      </div>
      
      <div class="form-group checkout-btn-container">
        <p>Total amount: $ <?php echo $_SESSION['total']; ?></p>
        <input type="submit" class="btn btn-success" id="checkout-btn" name="place_order" value="Place Order" />
      </div>
    </form>
  </div>
</section>

<?php include('layouts/footer.php'); ?>

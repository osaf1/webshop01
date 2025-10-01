<?php
session_start();
include('server/connection.php');

// 1. Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: /account.php");
    exit();
}

// 2. Ensure there is a total to pay
if (!isset($_SESSION['total']) || $_SESSION['total'] <= 0) {
    header("Location: /cart.php");
    exit();
}

// 3. Optional: Use a one-time token for extra security
if (!isset($_SESSION['payment_token'])) {
    $_SESSION['payment_token'] = bin2hex(random_bytes(32));
}

// 4. Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['payment_token']) || $_POST['payment_token'] !== $_SESSION['payment_token']) {
        die("Invalid payment attempt.");
    }
    unset($_SESSION['payment_token']); // invalidate token

    if (isset($_POST['order_pay_btn'])) {
        $order_status = $_POST['order_status'];
        $order_total_price = $_POST['order_total_price']; // fixed typo
        $order_id = $_POST['order_id']; // get order_id
        // You can now process the payment logic here
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" 
        rel="stylesheet" 
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" 
        crossorigin="anonymous">

  <!-- Your custom CSS -->
  <link rel="stylesheet" href="/assets/css/style.css"/>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 fixed-top">
    <div class="container">
      <img class="logo" src="/assets/imgs/logo01.avif" alt="Logo"/>
      <h2 class="brand">Orange</h2>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
              data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" 
              aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse nav-buttons" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="/index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="/shop.php">Shop</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Blog</a></li>
          <li class="nav-item"><a class="nav-link" href="/contact.php">Contact us</a></li>
          <li class="nav-item">
            <a href="/cart.php"><i class="fa fa-shopping-bag"></i></a>
            <a href="/account.php"><i class="fa-solid fa-circle-user"></i></a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Payment Section -->
  <section class="my-5 py-5">
    <div class="container text-center mt-3 pt-5">
      <h2 class="fw-bold">Payment</h2>
      <hr class="mx-auto">
    </div>

    <div class="mx-auto container text-center">
    <p>Total payment: $ <?php echo isset($_SESSION['total']) ? $_SESSION['total'] : 0; ?></p>

    <form method="post" action="">
        <input type="hidden" name="payment_token" value="<?php echo $_SESSION['payment_token']; ?>">
        <input type="submit" name="order_pay_btn" class="btn btn-primary" value="Pay Now">
    </form>
</div>

    </div>
  </section>
  

  <!-- Footer -->
  <footer class="mt-5 py-5">
    <div class="row container mx-auto pt-5">
      <div class="footer-one col-lg-3 col-md-6 col-sm-12">
        <img class="logo" src="/assets/imgs/logo01.avif" alt="Logo">
        <p class="pt-3">We provide the best products for the most affordable prices</p>
      </div>

      <div class="footer-one col-lg-3 col-md-6 col-sm-12">
        <h5 class="pb-2">Features</h5>
        <ul class="text-uppercase">
          <li><a href="#">Men</a></li>
          <li><a href="#">Women</a></li>
          <li><a href="#">Boys</a></li>
          <li><a href="#">Girls</a></li>
          <li><a href="#">New Arrivals</a></li>
          <li><a href="#">Clothes</a></li>
        </ul>
      </div>

      <div class="footer-one col-lg-3 col-md-6 col-sm-12">
        <h5 class="pb-2">Contact Us</h5>
        <div>
          <h6 class="text-uppercase">Address</h6>
          <p>1234 Street Name, City</p>
        </div>
        <div>
          <h6 class="text-uppercase">Phone</h6>
          <p>123 456 7890</p>
        </div>
        <div>
          <h6 class="text-uppercase">Email</h6>
          <p>info@email.com</p>
        </div>
      </div>

      <div class="footer-one col-lg-3 col-md-6 col-sm-12">
        <h5 class="pb-2">Instagram</h5>
        <div class="row">
          <img src="/assets/imgs/featured1.png" class="img-fluid w-25 h-100 m-2" alt="Featured"/>
          <img src="/assets/imgs/dress1.jpeg" class="img-fluid w-25 h-100 m-2" alt="Dress"/>
          <img src="/assets/imgs/shoe1.avif" class="img-fluid w-25 h-100 m-2" alt="Shoe"/>
          <img src="/assets/imgs/watche1.webp" class="img-fluid w-25 h-100 m-2" alt="Watch"/>
          <img src="/assets/imgs/shoes4.jpg" class="img-fluid w-25 h-100 m-2" alt="Shoes"/>
        </div>
      </div>
    </div>

    <div class="copyright mt-5">
      <div class="d-flex justify-content-center align-items-center gap-3 flex-wrap">
        <img src="/assets/imgs/payment01.avif" style="height: 30px;" alt="Payment Methods">
        <p class="mb-0 text-nowrap">eCommerce © 2025 All Rights Reserved</p>
        <div>
          <a href="#"><i class="fab fa-facebook"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" 
          integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" 
          crossorigin="anonymous"></script>
</body>
</html>

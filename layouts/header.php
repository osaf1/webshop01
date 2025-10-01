<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <link rel="stylesheet" href="assets/css/style.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 fixed-top">
    <div class="container">
      <img class="logo" src="assets/imgs/logo01.avif"/>
      <h2 class="brand">Orange</h2>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Corrected navbar content -->
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <!-- Left-aligned nav links -->
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact us</a></li>
        </ul>

        <!-- Centered search form -->
        <div class="mx-auto" style="min-width:300px; max-width:500px;">
          <form method="get" action="search.php" class="d-flex">
            <input type="text" name="q" placeholder="Search products..." 
                   value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>" 
                   class="form-control rounded-start" style="flex:1;"/>
                   <button type="submit" 
        style="background-color: coral; border-color: coral; color: white;" 
        class="btn rounded-end">
  Search
</button>

          </form>
        </div>

        <!-- Right-aligned icons -->
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item"><a href="cart.php"><i class="fa fa-shopping-bag"></i></a></li>
          <li class="nav-item"><a href="account.php"><i class="fa-solid fa-circle-user"></i></a></li>
        </ul>
      </div>
      <!-- End corrected navbar content -->

    </div>
  </nav>
</body>
</html>

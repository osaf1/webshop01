<?php

include('server/connection.php');

if(isset($_GET['product_id'])){
   $product_id = $_GET['product_id'];
   $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
   $stmt->bind_param("i", $product_id);

   $stmt->execute();

   $product = $stmt->get_result();
   $row = $product->fetch_assoc();





  //no product id was given
}else{
  header('location: index.php');
}










?>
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
      <div class="collapse navbar-collapse nav-buttons" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          
          <li class="nav-item">
            <a class="nav-link" href="index.php">Home</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="shop.php">Shop</a>
          </li>


          <li class="nav-item">
            <a class="nav-link" href="#">Blog</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="contact.php">Contact us</a>
          </li>

          <li class="nav-item">
            <a href="cart.php"><i class="fa fa-shopping-bag"></i></a>
            <a href="account.php"><i class="fa-solid fa-circle-user"></i></a>
          </li>

          
         
          

        </ul>
      </div>
    </div>
  </nav>

       <!---single product-->
       <section class="container single-product my-5 pt-5">
        <div class="row mt-5">
          
          <div class="col-lg-5 col-md-6 col-sm-12">
              <img class="img-fluid w-100 pb-1" src="assets/imgs/<?php echo $row['product_image1']; ?>" id="mainImg" />

             <div class="small-img-group">
              <div class="small-img-col">
              <img src="assets/imgs/<?php echo $row['product_image1']; ?> " width="100%" class="small-img" />

              </div>
              <div class="small-img-col">
                <img src="assets/imgs/<?php echo $row['product_image2']; ?>" width="100%" class="small-img"/>
              </div>
              <div class="small-img-col">
                <img src="assets/imgs/<?php echo $row['product_image3']; ?>" width="100%" class="small-img"/>
              </div>
              <div class="small-img-col">
                <img src="assets/imgs/<?php echo $row['product_image4']; ?>" width="100%" class="small-img"/>
              </div>
             </div>
            </div>
             


          <div class="col-lg-6 col-md-12 col-sm-12">
            
              <h3 class="py-4"><?php echo $row['product_name']?></h3>
              <h2>$<?php echo $row['product_price']?></h2>

            <form method="POST" action="cart.php">
              <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
              <input type="hidden" name="product_name" value="<?php echo $row['product_name']; ?>">
              <input type="hidden" name="product_price" value="<?php echo $row['product_price']; ?>">
              <input type="hidden" name="product_image1" value="<?php echo $row['product_image1']; ?>">
              <input type="hidden" name="product_quantity" value="1">
             <button type="submit" name="add_to_cart">Add to Cart</button>
            </form>

              
              <h4 class="mt-5 mb-5">product details</h4>
              <span>
              <?php echo $row['product_description']?>
              </span>
          </div>
            
            
        </div>
       </section>
       

          <!--realated products-->


   <section id="realated-products" class="my-5 pb5">
    <div class="container text-center mt-5 py-5">
      <h3>Realated products</h3>
      <hr class="mx-auto">
    </div>
    
   

    <div class="row mx-auto container-fluid">
       <?php include('server/get_featured_products.php');?>
       <?php while($row = $featured_products->fetch_assoc()) { ?>
  <div class="product text-center col-lg-3 col-md-4 col-md-12 mb-4">
    <img class="img-fluid mb-3" src="assets/imgs/<?php echo trim($row['product_image1']); ?>"/>

    <div class="star mt-2">
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
      <i class="fas fa-star"></i>
    </div>
    <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
    <h4 class="p-price">$ <?php echo $row['product_price']; ?></h4>
      <a href="<?php echo  "single_product.php?product_id=". $row['product_id'];?>"><button class="buy-btn">Buy Now</button></a>
  </div>
<?php } ?>
  </div>
</section>



       <!--footer-->

       <footer class="mt-5 py-5">
        <div class="row container mx-auto pt-5">
          <div class=" footer-one col-lg-3 col-md-6 col-sm-12">
            <img class="logo" src="assets/imgs/logo01.avif">
            <p class="pt-3">We provide the best products for the most affordable prices</p>
          </div>
          <div class=" footer-one col-lg-3 col-md-6 col-sm-12">
           <h5 class="pb-2"> Features</h5>
           <ul class="text-uppercase">
            <li><a href="#">men</a></li>
            <li><a href="#">woman</a></li>
            <li><a href="#">boys</a></li>
            <li><a href="#">girls</a></li>
            <li><a href="#">new arrivals</a></li>
            <li><a href="#">clothes </a></li>
           </ul>
          </div>
  
          <div class=" footer-one col-lg-3 col-md-6 col-sm-12">
            <h5 class="pb-2"> Contct Us</h5>
            <div>
              <h6 class="text-uppercase">Address</h6>
              <p>1234 Street Name, city</p>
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
            <div class=" footer-one col-lg-3 col-md-6 col-sm-12">
              <h5 class="pb-2"> Instagram</h5>
              <div class="row">
                <img src="assets/imgs/featured1.png" class="img-fluid w-25 h-100 m-2"/>
                <img src="assets/imgs/o1.jpg" class="img-fluid w-25 h-100 m-2"/>
                <img src="assets/imgs/shoe1.avif" class="img-fluid w-25 h-100 m-2"/>
                <img src="assets/imgs/watche1.webp" class="img-fluid w-25 h-100 m-2"/>
                <img src="assets/imgs/shoes4.jpg" class="img-fluid w-25 h-100 m-2"/>
              </div>
            </div>
        </div>
  
        <div class="copyright mt-5">
          <div class="d-flex justify-content-center align-items-center gap-3 flex-wrap">
            <img src="assets/imgs/payment01.avif" style="height: 30px;">
            <p class="mb-0 text-nowrap">eCommerce @ 2025 All Rights Reserved</p>
            <div>
              <a href="#"><i class="fab fa-facebook"></i></a>
              <a href="#"><i class="fab fa-instagram"></i></a>
              <a href="#"><i class="fab fa-twitter"></i></a>
            </div>
          </div>
        </div>
  
       </footer>




  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  <script>
         var mainImg = document.getElementById("mainImg");
         var smallImgs = document.querySelectorAll(".small-img");

         smallImgs.forEach(function(img) {
         img.onclick = function() {
         mainImg.src = this.src;
          };
          });

  </script>
</body>
</html>
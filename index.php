<?php include('layouts/header.php');?>





   <!--Home-->
   <section id="home">
    <div class="container">
      <h5>NEW ARRIVALS</h5>
      <h1><span>Best Prices</span> This Season</h1>
      <p> Eshop offers the best products for the most affordable Prices</p>
     <a href="shop.php"><button> Shop Now </button> </a>

    </div>
   </section>


   <!--Brand-->
   <section id="brand" class="container">
    <div class="row">
      <img class="img-fluid col-lg-3 col-md-6 col-sm-12" src="assets/imgs/brand1.webp"/>
      <img class="img-fluid col-lg-3 col-md-6 col-sm-12" src="assets/imgs/brand2.webp"/>
      <img class="img-fluid col-lg-3 col-md-6 col-sm-12" src="assets/imgs/brand3.jpg"/>
      <img class="img-fluid col-lg-3 col-md-6 col-sm-12" src="assets/imgs/brand4.jpg"/>
    </div>
   </section>

   <!---New-->

   <section id="new" class="w-100">
    <div class="row p-0 m-0">
      <!--one-->
      <div class="one col-lg-4 col-md-12 col-sm-12 p-0">
        <img class="img-fluid" src="assets/imgs/shoe1.avif"/>
        <div class="details">
          <h2>Extreamly Awesome Shoes</h2>
          <a href="shop.php"><button class="text-uppercase">Shop New</button></a>
        </div>
      </div>
      <!--two-->
      <div class="one col-lg-4 col-md-12 col-sm-12 p-0">
        <img class="img-fluid" src="assets/imgs/polo.webp"/>
        <div class="details">
          <h2>Awesome Jacket</h2>
          <a href="shop.php"><button class="text-uppercase">Shop New</button></a>
        </div>
      </div>
       <!--three-->
       <div class="one col-lg-4 col-md-12 col-sm-12 p-0">
        <img class="img-fluid" src="assets/imgs/vancleef.avif"/>
        <div class="details">
          <h2> Whatches</h2>
          <a href="shop.php"><button class="text-uppercase">Shop New</button></a>
        </div>
      </div>
    </div>
   </section>



  


   <!-- Featured Section -->
<section id="featured" class="my-5 pb-5">
  <div class="container text-center mt-5 py-5">
    <h3>Our Featured</h3>
    <hr class="mx-auto">
    <p>Here you can check out our featured products</p>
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




    <!--banner-->

    <section id="banner" class="my-5 py-5">
      <div class="container">
        <h4>MID SEASON'S SALE</h4>
        <h1>Autumn collection <br> Up to 30% OFF</h1>
        <a href="shop.php"><button class="text-uppercase">Shop now</button></a>
      </div>
    </section>

    <!--clothes-->
        
 <section id="featured" class="my-5 pb-5">
      <div class="container text-center mt-5 py-5">
      <h3>Our Dresses</h3>
      <hr class="mx-auto">
      <p>Here you can check out our dresses</p>
      </div>
      

      <div class="row mx-auto container-fluid">
       <?php include('server/get_dresses.php');?>
       <?php while($row = $coats_products->fetch_assoc()) { ?>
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
    <a href="single_product.php?product_id=<?= $row['product_id'] ?>"><button class="buy-btn">Buy Now</button></a>
  </div>
<?php } ?>


        
       




         
      </div>
 </section>
     


     <!--watches-->



    <section id="featured" class="my-5 py-5">
      <div class="container text-center mt-5 py-5">
        <h3>Best Whatches</h3>
        <hr class="mx-auto">
        <p>check out our unique Whatches</p>
      </div>
      <div class="row mx-auto container-fluid">
       <?php include('server/get_watches.php');?>
       <?php while($row = $watch_products->fetch_assoc()) { ?>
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
       <a href="single_product.php?product_id=<?= $row['product_id'] ?>"><button class="buy-btn">Buy Now</button></a>

     </div>
     <?php } ?>
     
     </div>
   </section>    


     <!--shoes-->


     <section id="featured" class="my-5 py-5">
      <div class="container text-center mt-5 py-5">
        <h3>Best Whatches</h3>
        <hr class="mx-auto">
        <p>check out our unique Whatches</p>
      </div>
      <div class="row mx-auto container-fluid">
       <?php include('server/get_shoes.php');?>
       <?php while($row = $shoes_products->fetch_assoc()) { ?>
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
       <a href="single_product.php?product_id=<?= $row['product_id'] ?>"><button class="buy-btn">Buy Now</button></a>
     </div>
     <?php } ?>
     
     </div>
   </section> 

   <?php include('layouts/footer.php');?>
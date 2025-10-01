<?php
session_start();
include('server/connection.php');

// if not logged in, redirect to login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('location: login.php?error=Please login first');
    exit;
}

// logout
if (isset($_GET['logout'])) {
    unset($_SESSION['logged_in']);
    unset($_SESSION['user_email']);
    unset($_SESSION['user_name']);
    session_destroy();
    header('location: login.php?message=You have logged out');
    exit;
}

if (isset($_POST['change_password'])) {
  $password = $_POST['password'];
  $confirm_password = $_POST['confirmpassword']; // fixed to match form name
  $user_email = $_SESSION['user_email'];

  // validate passwords
  if ($password !== $confirm_password) {
      header('location: account.php?error=Passwords do not match');
      exit;
  } elseif (strlen($password) < 6) {
      header('location: account.php?error=Password must be at least 6 characters');
      exit;
  } else {
      $stmt = $conn->prepare("UPDATE users SET user_password=? WHERE user_email=?");
      $hashed_password = password_hash($password, PASSWORD_DEFAULT);
 // ⚠️ use password_hash() instead of md5 in production
      $stmt->bind_param('ss', $hashed_password, $user_email);

      if ($stmt->execute()) {
          header('location: account.php?message=Password has been updated successfully');
          exit;
      } else {
          header('location: account.php?error=Could not update password');
          exit;
      }
  }
}

//get the orders

if(isset($_SESSION['logged_in'])){

  $user_id = $_SESSION['user_id'];
  $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id=?");
  $stmt->bind_param('i', $user_id);
  $stmt->execute();
  $orders = $stmt->get_result();
}



?>








<?php include('layouts/header.php');?>
     
            <!---account-->
 
 
<section class="my-5 py-5"> <div class="row container mx-auto">
   <div class="text-center mt-3 pt-5 col-lg-6 col-md-12 col-sm-12"> 
    <h3 class="font-weight-bold">Account info</h3> 
    <hr class="mx-auto"> <div class="account-info">
       <p>Name<span> <?php if(isset($_SESSION['user_name'])) {echo $_SESSION['user_name'];}?></span></p> 
       <p>Email <span><?php if(isset($_SESSION['user_name'])){echo $_SESSION['user_email'];}?></span></p> 
       <p><a href="#orders" id="order-btn">Your orders</a></p> 
       <p><a href="account.php?logout=1" id="logout-btn">Logout</a></p>
       </div> </div> <div class="col-lg-6 col-md-12 col-sm-12"> 
        <form id="account-info" method="POST" action= "account.php"> 
        <p class="text-center" style="color:red"><?php if(isset($_GET['error'])){ echo $_GET['error'];}
          ?></p>
          <p class="text-center" style="color:green"><?php if(isset($_GET['message'])){ echo $_GET['message'];}
          ?></p>
          <h3>Change Password</h3> 
          <hr class="mx-auto">
           <div class="form-group"> 
            <label>Password</label> <input type="password" class="form-control" id="account-password" name="password" placeholder="password" required/> </div> <div class="form-group"> <label>Confirm Password</label> <input type="password" class="form-control" id="account-password-confirm" name="confirmpassword" placeholder="password" required/> 
          </div> 
          <div class="form-group"> 
            <input type="submit" value="Change password" name= "change_password" class="btn" id="Change-pass-btn"> 
 </div> 
 </form>
   </div> 
   </div>
</section>





         


             <!----orders-->
             <section id="orders" class="orders container my-5 py-3">
  <div class="container mt-2">
    <h2 class="font-weight-bold text-center">Your Orders</h2>
    <hr class="mx-auto">
  </div>

  <table class="table table-bordered mt-5 pt-5">
    <thead class="thead-dark">
      <tr>
        <th>Order id</th>
        <th>Order cost</th>
        <th>Order status</th>
        <th>Order Date</th>
        <th>Order details</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $orders->fetch_assoc()){ ?>
      <tr>
        <td><?php echo $row['order_id']; ?></td>
        <td><?php echo $row['order_cost']; ?></td>
        <td><?php echo $row['order_status']; ?></td>
        <td><?php echo $row['order_date']; ?></td> <!-- fixed typo -->
        <td>
          <form method="POST" action="order_details.php">
            <input type="hidden" value="<?php echo $row['order_id']?>" name="order_id">
            <input type="hidden" name="id" value="<?php echo $row['order_id']; ?>"/>
            <input class="btn order-details-btn" type="submit" value="Details">
          </form>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</section>




<?php include('layouts/footer.php');?>

<?php
session_start();
include('server/connection.php');

// enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_POST['login_btn'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // fetch user by email only
    $stmt = $conn->prepare("SELECT user_id, user_name, user_email, user_password 
                            FROM users WHERE user_email = ? LIMIT 1");
    $stmt->bind_param('s', $email);

    if ($stmt->execute()) {
        $stmt->bind_result($user_id, $user_name, $user_email, $hashedPassword);
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->fetch();

            // verify password
            if (password_verify($password, $hashedPassword)) {
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_name'] = $user_name;
                $_SESSION['user_email'] = $user_email;
                $_SESSION['logged_in'] = true;

                header('location: account.php?message=logged in successfully');
                exit;
            } else {
                header('location: login.php?error=Wrong password');
                exit;
            }
        } else {
            header('location: login.php?error=No account found with that email');
            exit;
        }
    } else {
        header('location: login.php?error=Something went wrong!');
        exit;
    }
}
?>







<?php include('layouts/header.php');?>


        <!---login-->
        <section class="my-5 py-5">
  <div class="container text-center mt-3 pt-5">
    <h2 class="form-wight-bold">Login</h2>
    <hr class="mx-auto">
  </div>
  <div class="mx-auto container">
    <form id="login-form" method="POST" action="login.php">
      <p style="color:red" class="text_center">
        <?php if(isset($_GET['error'])){ echo $_GET['error']; } ?>
      </p>
      <div class="form-group">
        <label>Email</label>
        <input type="email" class="form-control" id="login-email" name="email" placeholder="Email" required/>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" class="form-control" id="login-password" name="password" placeholder="Password" required/>
      </div>
      <div class="form-group">
        <input type="submit" class="btn" id="login-btn" name="login_btn" value="Login"/>
      </div>
      <div class="form-group">
        <a id="register-url" href="register.php" class="btn">Don't have an account? Register</a>
      </div>
    </form>
  </div>
</section>


<?php include('layouts/footer.php');?>
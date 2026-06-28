<?php
session_start();
include('../logic/koneksi.php');

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Plancraft Login</title>
  <link rel="stylesheet" href="../css/style.css" />
</head>

<body>
  <div class="logo">
    <img src="../assets/images/no-bg-pc-1-2.png" alt="Plancraft Logo" class="logo-img" />
    <h1>PLANCRAFT</h1>
  </div>
  <div class="container">
    <form class="login-form" action="../logic/konfirmasilogin.php" method="post">
      <div class="form-group">
        <label for="username">Username</label>
        <input id="username" name="username" type="username" placeholder="Enter your username" />
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" placeholder="Enter your password" />
      </div>

      <div class="form-group">
        <button type="submit" name="login" value="login">Sign In</button>
        <a href="#" class="forgot">Forgot Password?</a>
      </div>

      <p class="signup">Don’t Have an Account? <a href="register.php">Sign Up Now</a></p>
    </form>
    <div class="right">
      <img src="../assets/images/kucing.png" alt="Pixel Background" class="pixel-bg" />
    </div>
  </div>
</body>

</html>
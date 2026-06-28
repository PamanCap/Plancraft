<?php
session_start();
include('../logic/koneksi.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>PlanCraft - Register</title>
  <link rel="stylesheet" href="../css/register.css" />
  <link href="../assets/fonts/Pixeled.ttf" rel="stylesheet">
</head>

<body>
  <header class="header">
    <img src="../assets/images/logo.png" alt="PlanCraft Logo" class="logo" />
    <h1 class="brand-title">PLANCRAFT</h1>
  </header>

  <div class="container">
    <div class="left-panel"></div>

    <div class="right-panel">
      <div class="bg-blur"></div>
      <form action="../logic/registerAkun.php" method="post">
        <div class="form-group">
          <label for="email">Email</label>
          <div class="input-wrapper">
            <input type="email" name="email" id="email" required />
          </div>
        </div>

        <div class="form-group">
          <label for="username">Username</label>
          <div class="input-wrapper">
            <input type="text" name="username" id="username" required />
          </div>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <div class="input-wrapper">
            <input type="password" name="password" id="password" required />
          </div>
        </div>

        <div class="form-group">
          <label for="confirm">Confirm Password</label>
          <div class="input-wrapper">
            <input type="password" name="confirm" id="confirm" required />
          </div>
        </div>

        <button type="submit" class="signup-btn"></button>
        <p class="signin-link">Already have an account? <a href="login.php">Sign in</a></p>
      </form>

    </div>
  </div>
</body>

</html>
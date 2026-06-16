<?php
include "template/config.php";
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Administrator</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="template/style/main-style.css">
</head>

<body class="login-page">
  <div class="main-index">
    <div class="wrapper">
      <div class="title">Login Here</div>
      <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger" role="alert" style="font-size: 14px; text-align: center;">
          <?php
          echo $_SESSION['error'];
          unset($_SESSION['error']);
          ?>
        </div>
      <?php endif; ?>
      <form action="" method="post">
        <div class="field">
          <label>Username</label><br>
          <input type="text" name="username" id="username" required>
        </div>
        <div class="field">
          <label>Password</label><br>
          <input type="password" name="password" id="password" required>
        </div>
        <div class="field">
          <input type="checkbox" id="show-password" onclick="togglePassword()"> Show Password
        </div>
        <div class="field">
          <input type="submit" value="Login">
        </div>
      </form>
    </div>
  </div>
</body>
<script src="template/bootstrap/js/bootstrap.bundle.min.js"></script>
</html>
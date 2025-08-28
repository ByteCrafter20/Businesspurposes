<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BYTE LINK - Sign Up</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1><b>BYTE LINK</b></h1>

  <form class="border" method="POST" action="register.php">
    <div class="BUSINESS">
      <h1>Sign Up</h1>

      <?php if (isset($_SESSION['error'])): ?>
        <p class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
      <?php endif; ?>
      <?php if (isset($_SESSION['success'])): ?>
        <p class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></p>
      <?php endif; ?>

      <input name="username" placeholder="Username" required><br><br>
      <input name="email" type="email" placeholder="Email" required><br><br>
      <input name="password" type="password" placeholder="Password" required><br><br>
      <input name="confirm_password" type="password" placeholder="Confirm Password" required><br><br>

      <input class="button" type="submit" value="Register">

      <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
  </form>

  <p>&copy; 2025 BYTE LINK All RIGHTS RESERVED.</p>
</body>
</html>
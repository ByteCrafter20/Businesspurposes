<?php
session_start();
include "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);

    $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $token = bin2hex(random_bytes(32));
        $expires = date("Y-m-d H:i:s", strtotime("+1 hour"));

        $stmt->close();
        $stmt = $conn->prepare("UPDATE users SET reset_token=?, reset_expires=? WHERE email=?");
        $stmt->bind_param("sss", $token, $expires, $email);
        $stmt->execute();

        // Simulate sending reset link (for real usage: mail() function)
        $_SESSION['success'] = "✅ Password reset link: <a href='reset-password.php?token=$token'>Click here</a>";
    } else {
        $_SESSION['error'] = "⚠️ No account found with that email.";
    }
    header("Location: forgot-password.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>BYTE LINK</h1>
  <form class="border" method="POST">
    <div class="BUSINESS">
      <h1>Forgot Password</h1>
      <?php if (isset($_SESSION['error'])): ?>
        <p class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
      <?php endif; ?>
      <?php if (isset($_SESSION['success'])): ?>
        <p class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></p>
      <?php endif; ?>
      <input type="email" name="email" placeholder="Enter your email" required><br><br>
      <input class="button" type="submit" value="Send Reset Link">
      <p><a href="login.php">Back to login</a></p>
    </div>
  </form>
</body>
</html>
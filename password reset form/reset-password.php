<?php
session_start();
include "config.php";

if (!isset($_GET["token"])) {
    die("Invalid request.");
}

$token = $_GET["token"];
$stmt = $conn->prepare("SELECT id, reset_expires FROM users WHERE reset_token=?");
$stmt->bind_param("s", $token);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    die("⚠️ Invalid or expired token.");
}

$stmt->bind_result($user_id, $expires);
$stmt->fetch();

if (strtotime($expires) < time()) {
    die("⚠️ Reset link expired. Please request again.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $password = $_POST["password"];
    $confirm = $_POST["confirm_password"];

    if ($password !== $confirm) {
        $_SESSION['error'] = "⚠️ Passwords do not match!";
        header("Location: reset-password.php?token=$token");
        exit();
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $stmt->close();
    $stmt = $conn->prepare("UPDATE users SET password=?, reset_token=NULL, reset_expires=NULL WHERE id=?");
    $stmt->bind_param("si", $hashed, $user_id);
    $stmt->execute();

    $_SESSION['success'] = "✅ Password updated! You can now login.";
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>BYTE LINK</h1>
  <form class="border" method="POST">
    <div class="BUSINESS">
      <h1>Reset Password</h1>
      <?php if (isset($_SESSION['error'])): ?>
        <p class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
      <?php endif; ?>
      <input type="password" name="password" placeholder="New Password" required><br><br>
      <input type="password" name="confirm_password" placeholder="Confirm Password" required><br><br>
      <input class="button" type="submit" value="Reset Password">
    </div>
  </form>
</body>
</html>
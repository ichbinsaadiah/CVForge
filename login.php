<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | CVForge</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/common.css" rel="stylesheet">
  <link href="assets/css/theme-toggle.css" rel="stylesheet">
</head>
<body class="light-mode text-dark" id="body-theme">

  <!-- Theme Toggle -->
  <div class="theme-toggle">
    <label class="switch">
      <input type="checkbox" id="themeSwitch">
      <span class="slider"></span>
    </label>
  </div>

  <div class="register-wrapper">
    <!-- Left Panel -->
    <div class="register-info">
      <img src="assets/img/logo.png" alt="CVForge Logo" class="logo-img mb-3">
      <h2>CVForge</h2>
      <p>Login to build your personalized online portfolio instantly.</p>
    </div>

    <!-- Login Form -->
    <div class="register-form">
      <h3>Welcome Back</h3>
      <form action="login_process.php" method="POST">
        <div class="mb-3">
          <label class="form-label">Email or Username</label>
          <input type="text" name="email" class="form-control" required>
        </div>
        <div class="mb-4">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-2 text-end">
          <a href="forgot_password.php" class="small">Forgot Password?</a>
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
        <p class="text-center mt-3 small">Don’t have an account? <a href="register.php">Register</a></p>
      </form>
    </div>
  </div>

  <script src="assets/js/theme-toggle.js"></script>
</body>
</html>

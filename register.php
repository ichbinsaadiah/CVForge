<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register | CVForge</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/theme-toggle.css" rel="stylesheet">
  <link href="assets/css/common.css" rel="stylesheet">
</head>
<body class="light-mode text-dark" id="body-theme">

  <!-- Dark/Light Theme Toggle -->
  <div class="theme-toggle">
    <label class="switch">
      <input type="checkbox" id="themeSwitch">
      <span class="slider"></span>
    </label>
  </div>

  <div class="register-wrapper">
    <!-- Left Info Card -->
    <div class="register-info">
      <img src="assets/img/logo.png" alt="CVForge Logo" class="logo-img mb-3">
      <h2>CVForge</h2>
      <p>Turn your resume into a stunning online portfolio — in just a few clicks.</p>
    </div>

    <!-- Right Form -->
    <div class="register-form">
      <h3>Create Your Account</h3>
      <form action="register_process.php" method="POST">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-4">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Register</button>
        <p class="text-center mt-3 small">Already have an account? <a href="login.php">Login</a></p>
      </form>
    </div>
  </div>

  <script src="assets/js/theme-toggle.js"></script>
</body>
</html>

<?php
session_start();
?>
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

      <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success" role="alert">
          <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
      <?php endif; ?>

      <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger" role="alert">
          <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
      <?php endif; ?>

      <form action="process_register.php" method="POST">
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
        <div class="mb-4">
          <label class="form-label">Confirm Password</label>
          <input type="password" name="confirm_password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Register</button>
        <p class="text-center mt-3 small">Already have an account? <a href="login.php">Login</a></p>
      </form>
    </div>
  </div>

  <!-- Toast Container -->
  <div class="position-fixed top-0 end-0 p-3" style="z-index: 1050">
    <div id="liveToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body" id="toastMessage"></div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS + Toast Logic -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const toastEl = document.getElementById('liveToast');
    const toastMsg = document.getElementById('toastMessage');

    <?php if (isset($_SESSION['success'])): ?>
      toastMsg.textContent = "<?= $_SESSION['success']; ?>";
      toastEl.classList.remove('bg-danger');
      toastEl.classList.add('bg-success');
      new bootstrap.Toast(toastEl).show();
      <?php unset($_SESSION['success']); ?>
    <?php elseif (isset($_SESSION['error'])): ?>
      toastMsg.textContent = "<?= $_SESSION['error']; ?>";
      toastEl.classList.remove('bg-success');
      toastEl.classList.add('bg-danger');
      new bootstrap.Toast(toastEl).show();
      <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
  </script>

  <!-- Theme Toggle Script -->
  <script src="assets/js/theme-toggle.js"></script>
</body>
</html>
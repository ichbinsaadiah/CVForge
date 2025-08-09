<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard | CVForge</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/common.css" rel="stylesheet">
  <link href="assets/css/theme-toggle.css" rel="stylesheet">

</head>
<body class="light-mode" id="body-theme">

  <!-- Theme Toggle -->
  <div class="theme-toggle">
    <label class="switch">
      <input type="checkbox" id="themeSwitch">
      <span class="slider"></span>
    </label>
  </div>

  <div class="dashboard-wrapper">
    <div class="dashboard-card">
      <img src="assets/img/logo.png" alt="CVForge Logo" class="logo-img">
      <h1>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h1>
      <p>Choose what you'd like to do next.</p>
      <div class="d-flex flex-column flex-md-row justify-content-center">
        <a href="create_resume.php" class="btn btn-primary btn-custom-lg">📄 Create Resume</a>
        <a href="create_portfolio.php" class="btn btn-outline-light btn-custom-lg">🌐 Build Portfolio</a>
      </div>
      <a href="logout.php" class="btn btn-danger btn-custom-lg mt-3">🚪 Logout</a>
    </div>
  </div>

  <script src="assets/js/theme-toggle.js"></script>
</body>
</html>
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
  <title>Create Resume | CVForge</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/theme-toggle.css" rel="stylesheet">
  <link href="assets/css/resume.css" rel="stylesheet">
  <style>
  /* Glassmorphism Toast */
  #resumeToast.toast {
    backdrop-filter: blur(8px);
    background: rgba(40, 167, 69, 0.85) !important; /* green success tone */
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    border-radius: 12px;
  }

  #resumeToast .toast-body {
    font-weight: 500;
    font-size: 15px;
  }
</style>
</head>
<body class="light-mode" id="body-theme">

  <!-- Theme Toggle -->
  <div class="theme-toggle">
    <label class="switch">
      <input type="checkbox" id="themeSwitch">
      <span class="slider"></span>
    </label>
  </div>

  <!-- Resume Form Container -->
  <div class="center-wrapper">
    <div class="glass-card">
      <h2 class="text-center mb-4">Build Your Resume</h2>

      <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1055">
  <div id="resumeToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">
        Resume saved successfully!
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>
<?php endif; ?>


      <!-- RESUME FORM START -->
      <form action="save_resume.php" method="POST" id="resumeForm">

        <!-- Header Info -->
        <h4 class="mb-3">1. Header Info</h4>
        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label">Full Name</label>
            <input type="text" class="form-control" name="full_name" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Professional Title</label>
            <input type="text" class="form-control" name="title" required>
          </div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Phone</label>
            <input type="text" class="form-control" name="phone" required>
          </div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label">Location (City, Country)</label>
            <input type="text" class="form-control" name="location" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">LinkedIn (optional)</label>
            <input type="url" class="form-control" name="linkedin">
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label">Portfolio URL (optional)</label>
          <input type="url" class="form-control" name="portfolio">
        </div>

        <hr>

        <!-- Summary -->
        <h4 class="mb-3">2. Professional Summary</h4>
        <div class="mb-4">
          <label class="form-label">Summary</label>
          <textarea class="form-control" name="summary" rows="4" placeholder="Write a brief summary about yourself..." required></textarea>
        </div>

        <hr>

        <!-- Work Experience -->
        <h4 class="mt-4">3. Work Experience</h4>
        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" id="noExperienceCheck">
          <label class="form-check-label" for="noExperienceCheck">
            I am a fresher with no work experience yet
          </label>
        </div>

        <div id="experience-section">
        </div>
        <!-- Add More Experience Button -->
        <div class="mb-4">
          <button type="button" class="btn btn-outline-primary" id="addExperience">+ Add Experience</button>
        </div>

        <hr>
<h4 class="mt-4">4. Education</h4>

<div id="education-section">
</div>

<div class="mb-4">
  <button type="button" class="btn btn-outline-primary" id="addEducation">+ Add Education</button>
</div>

<!-- Skills Section -->
<hr>
<h4 class="mt-4">5. Skills</h4>
<div class="mb-3">
  <label for="skill-input" class="form-label">Add Skills <small class="text-muted">(press Enter after each skill)</small></label>
  
  <!-- Input Field -->
  <input type="text" id="skill-input" class="form-control" placeholder="Type a skill and press Enter">
  
  <!-- Skill Tags Container (hidden by default) -->
  <div id="skills-container" class="skills-box form-control flex-wrap gap-2 mt-2" style="min-height: 55px; padding: 8px; display: none;"></div>
  
  <!-- Hidden field to hold comma-separated skills -->
  <input type="hidden" name="skills" id="skills-hidden">
</div>

<hr>
<h4 class="mt-4">6. Projects</h4>
<div id="projects-section">
  <!-- Project entries will be dynamically added here -->
</div>
<button type="button" class="btn btn-outline-primary mb-4" id="addProject">+ Add Project</button>

<hr>
<h4 class="mt-4">6. Certifications</h4>
<div id="certifications-section">
  <!-- Future certification fields will go here -->
</div>
<button type="button" class="btn btn-outline-primary mb-4" id="addCertification">+ Add Certification</button>

<hr>
<h4 class="mt-4">7. Languages & Interests</h4>
<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label">Languages Spoken</label>
    <input type="text" class="form-control" name="languages" placeholder="e.g. English, Hindi, French">
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label">Interests / Hobbies</label>
    <input type="text" class="form-control" name="interests" placeholder="e.g. Reading, Design, Hiking">
  </div>
</div>

<!-- Hidden fields to pass dynamic data to PHP -->
<input type="hidden" name="education">
<input type="hidden" name="experience">
<input type="hidden" name="certificates">
<input type="hidden" name="projects">

        <!-- Form Submit -->
        <div class="text-center">
          <button type="submit" class="btn btn-success px-5 py-2">Save Resume</button>
        </div>
      </form>
      <!-- RESUME FORM END -->
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  var toastEl = document.getElementById('resumeToast');
  if (toastEl) {
    var toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();

    setTimeout(() => {
      toastEl.classList.remove("show");
    }, 3000);

    // Remove ?success=1 from URL without reloading
    const url = new URL(window.location);
    url.searchParams.delete('success');
    window.history.replaceState({}, document.title, url);
  }
});
</script>

  <script src="assets/js/experience-section.js"></script>
  <script src="assets/js/education-section.js"></script>
  <script src="assets/js/skills-section.js"></script>
  <script src="assets/js/project-section.js"></script>
  <script src="assets/js/certification-section.js"></script>
  <script src="assets/js/resume-submit.js"></script>
  <script src="assets/js/theme-toggle.js"></script>
</body>
</html>

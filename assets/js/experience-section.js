document.addEventListener("DOMContentLoaded", function () {
  const addBtn = document.getElementById("addExperience");
  const experienceSection = document.getElementById("experience-section");
  const fresherCheck = document.getElementById("noExperienceCheck");

  function createExperienceCard() {
    const div = document.createElement("div");
    div.className = "experience-group border rounded p-3 mb-3";
    div.innerHTML = `
      <div class="mb-2">
        <label class="form-label">Job Title</label>
        <input type="text" name="job_title[]" class="form-control" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Company</label>
        <input type="text" name="company[]" class="form-control" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Duration</label>
        <input type="text" name="duration[]" class="form-control" placeholder="e.g. Jan 2022 – Dec 2023" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Description / Key Projects (optional)</label>
        <textarea name="description[]" class="form-control" rows="3"></textarea>
      </div>
      <div class="text-end">
        <button type="button" class="btn btn-danger btn-sm remove-experience">Remove</button>
      </div>
    `;
    experienceSection.appendChild(div);
    attachRemoveButtons();
  }

  function attachRemoveButtons() {
    const removeBtns = document.querySelectorAll(".remove-experience");
    removeBtns.forEach(btn => {
      btn.onclick = () => {
        btn.closest(".experience-group").remove();
      };
    });
  }

  addBtn.addEventListener("click", function () {
    createExperienceCard();
  });

  fresherCheck.addEventListener("change", function () {
    if (this.checked) {
      experienceSection.innerHTML = "";
      experienceSection.style.display = "none";
      addBtn.style.display = "none";
    } else {
      experienceSection.style.display = "block";
      addBtn.style.display = "inline-block";
    }
  });
});
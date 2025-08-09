document.addEventListener("DOMContentLoaded", function () {
  const addBtn = document.getElementById("addProject");
  const projectSection = document.getElementById("projects-section");

  function getProjectCount() {
    return projectSection.querySelectorAll(".project-group").length + 1;
  }

  function createProjectCard() {
    const count = getProjectCount();
    const div = document.createElement("div");
    div.className = "project-group border rounded p-3 mb-3";
    div.innerHTML = `
      <h5>Project ${count}</h5>
      <div class="mb-2">
        <label class="form-label">Project Title</label>
        <input type="text" name="project_title[]" class="form-control" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Description</label>
        <textarea name="project_description[]" class="form-control" rows="2" required></textarea>
      </div>
      <div class="text-end">
        <button type="button" class="btn btn-danger btn-sm remove-project">Remove</button>
      </div>
    `;
    projectSection.appendChild(div);
    updateProjectHeaders();
    attachRemoveButtons();
  }

  function updateProjectHeaders() {
    const headers = projectSection.querySelectorAll(".project-group h5");
    headers.forEach((header, index) => {
      header.textContent = `Project ${index + 1}`;
    });
  }

  function attachRemoveButtons() {
    const removeBtns = projectSection.querySelectorAll(".remove-project");
    removeBtns.forEach(btn => {
      btn.onclick = () => {
        btn.closest(".project-group").remove();
        updateProjectHeaders();
      };
    });
  }

  addBtn.addEventListener("click", function () {
    createProjectCard();
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const skillInput = document.getElementById("skill-input");
  const skillsContainer = document.getElementById("skills-container");
  const skillsHiddenInput = document.getElementById("skills-hidden");

  let skills = [];

  function updateHiddenInput() {
    skillsHiddenInput.value = skills.join(",");
  }

  function renderSkills() {
  skillsContainer.innerHTML = "";
  if (skills.length === 0) {
    skillsContainer.style.display = "none";
    return;
  }

  skillsContainer.style.display = "flex";
  skillsContainer.style.flexWrap = "wrap";

  skills.forEach((skill, index) => {
    const tag = document.createElement("span");
    tag.className = "badge bg-primary me-2 mb-2";
    tag.style.padding = "8px 12px";
    tag.innerHTML = `${skill} <span style="cursor:pointer; margin-left:8px;" data-index="${index}">&times;</span>`;
    skillsContainer.appendChild(tag);
  });

  updateHiddenInput();
}

  skillInput.addEventListener("keydown", function (e) {
    if (e.key === "Enter" && skillInput.value.trim() !== "") {
      e.preventDefault();
      skills.push(skillInput.value.trim());
      skillInput.value = "";
      renderSkills();
    }
  });

  skillsContainer.addEventListener("click", function (e) {
    if (e.target.tagName === "SPAN" && e.target.dataset.index) {
      const index = parseInt(e.target.dataset.index);
      skills.splice(index, 1);
      renderSkills();
    }
  });
});

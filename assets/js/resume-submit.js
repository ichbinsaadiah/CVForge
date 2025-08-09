document.querySelector("#resumeForm").addEventListener("submit", function () {
  document.querySelector("input[name='education']").value = JSON.stringify(educationArray);
  document.querySelector("input[name='experience']").value = JSON.stringify(experienceArray);
  document.querySelector("input[name='certificates']").value = JSON.stringify(certificationArray);
  document.querySelector("input[name='projects']").value = JSON.stringify(projectsArray);
});
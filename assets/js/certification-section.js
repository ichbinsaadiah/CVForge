document.addEventListener("DOMContentLoaded", function () {
  const addBtn = document.getElementById("addCertification");
  const certSection = document.getElementById("certifications-section");

  function getCertCount() {
    return certSection.querySelectorAll(".certification-group").length + 1;
  }

  function createCertCard() {
    const count = getCertCount();
    const div = document.createElement("div");
    div.className = "certification-group border rounded p-3 mb-3";
    div.innerHTML = `
      <h5>Certification ${count}</h5>
      <div class="mb-2">
        <label class="form-label">Certificate Title</label>
        <input type="text" name="certificate_title[]" class="form-control" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Issuer / Organization</label>
        <input type="text" name="certificate_issuer[]" class="form-control" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Year</label>
        <input type="text" name="certificate_year[]" class="form-control" required>
      </div>
      <div class="text-end">
        <button type="button" class="btn btn-danger btn-sm remove-certification">Remove</button>
      </div>
    `;
    certSection.appendChild(div);
    updateCertHeaders();
    attachRemoveButtons();
  }

  function updateCertHeaders() {
    const headers = certSection.querySelectorAll(".certification-group h5");
    headers.forEach((header, index) => {
      header.textContent = `Certification ${index + 1}`;
    });
  }

  function attachRemoveButtons() {
    const removeBtns = certSection.querySelectorAll(".remove-certification");
    removeBtns.forEach(btn => {
      btn.onclick = () => {
        btn.closest(".certification-group").remove();
        updateCertHeaders();
      };
    });
  }

  addBtn.addEventListener("click", function () {
    createCertCard();
  });
});

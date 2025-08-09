document.addEventListener('DOMContentLoaded', function () {
  const educationSection = document.getElementById('education-section');
  const addEducationBtn = document.getElementById('addEducation');

  function createEducationCard() {
    const group = document.createElement('div');
    group.className = 'education-group border rounded p-3 mb-3';
    group.innerHTML = `
      <div class="mb-2">
        <label class="form-label">Qualification</label>
        <input type="text" name="qualification[]" class="form-control" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Institution</label>
        <input type="text" name="institution[]" class="form-control" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Duration</label>
        <input type="text" name="edu_duration[]" class="form-control" placeholder="e.g. 2018 – 2022" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Description (optional)</label>
        <textarea name="edu_description[]" class="form-control" rows="3"></textarea>
      </div>
      <div class="text-end">
        <button type="button" class="btn btn-danger btn-sm remove-education">Remove</button>
      </div>
    `;
    educationSection.appendChild(group);
    attachRemoveListeners();
  }

  function attachRemoveListeners() {
    const removeBtns = document.querySelectorAll('.remove-education');
    removeBtns.forEach(btn => {
      btn.onclick = () => {
        btn.closest('.education-group').remove();
      };
    });
  }

  addEducationBtn.addEventListener('click', function () {
    createEducationCard();
  });
});

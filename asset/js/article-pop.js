// Get modal elements
const modalEl = document.getElementById("add-article-modal");
const addArticleBtnEl = document.getElementById("add-article-btn");
const closeBtnEl = document.getElementById("close-modal");
const cancelBtnEl = document.getElementById("cancel-btn");
const formEl = document.getElementById("add-article-form");

// Open modal
addArticleBtnEl.addEventListener("click", function () {
  modalEl.classList.add("active");
  document.body.style.overflow = "hidden";
});

// Close modal functions
function closeModal() {
  modalEl.classList.remove("active");
  document.body.style.overflow = "auto";
  formEl.reset();
  clearErrors();

  clearFilePreview();
}

closeBtnEl.addEventListener("click", closeModal);
cancelBtnEl.addEventListener("click", closeModal);

// Close modal when clicking overlay
modalEl.addEventListener("click", function (e) {
  if (e.target === modalEl) {
    closeModal();
  }
});

// Close modal with Escape key
document.addEventListener("keydown", function (e) {
  if (e.key === "Escape" && modalEl.classList.contains("active")) {
    closeModal();
  }
});

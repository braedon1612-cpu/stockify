document.addEventListener("DOMContentLoaded", () => {
  const registerForm = document.getElementById("registerFormElem");

  if (registerForm) {
    registerForm.addEventListener("submit", (e) => {
      const name = document.getElementById("regName").value.trim();
      const email = document.getElementById("regEmail").value.trim();
      const password = document.getElementById("regPassword").value;

      // Simple client-side validation
      if (!name || !email || !password) {
        e.preventDefault();
        alert("All fields are required.");
        return;
      }

      if (password.length < 6) {
        e.preventDefault();
        alert("Password must be at least 6 characters long.");
      }
    });
  }
});

document.addEventListener("DOMContentLoaded", () => {
  const loginForm = document.getElementById("loginForm");

  if (loginForm) {
    loginForm.addEventListener("submit", (e) => {
      const email = document.getElementById("loginEmail").value.trim();
      const password = document.getElementById("loginPassword").value;

      // Simple client-side validation
      if (!email || !password) {
        e.preventDefault();
        alert("Please enter both email and password.");
      }
    });
  }
});

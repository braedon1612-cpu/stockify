// assets/js/auth.js

// Example: Password visibility toggle (optional, works on both register and login)
document.addEventListener("DOMContentLoaded", () => {
  const togglePassword = (inputId) => {
    const input = document.getElementById(inputId);
    if (!input) return;

    const btn = document.createElement("button");
    btn.type = "button";
    btn.textContent = "Show";
    btn.classList.add("btn", "secondary-btn", "toggle-password");
    input.parentNode.insertBefore(btn, input.nextSibling);

    btn.addEventListener("click", () => {
      if (input.type === "password") {
        input.type = "text";
        btn.textContent = "Hide";
      } else {
        input.type = "password";
        btn.textContent = "Show";
      }
    });
  };

  togglePassword("loginPassword");
  togglePassword("regPassword");
});

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | Stockify</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body>

  <div class="auth-container">
    <div class="auth-card">
      <div class="logo">
        <h1>Stockify</h1>
        <p>Wholesale Solutions Made Simple</p>
      </div>

      <div class="auth-form">
        <h2>Create Account</h2>
        <form id="registerFormElem" action="backend/register_user.php" method="POST">
          <div class="form-group">
            <label for="regName">Full Name</label>
            <input type="text" id="regName" name="name" placeholder="John Doe" required>
          </div>

          <div class="form-group">
            <label for="regEmail">Email Address</label>
            <input type="email" id="regEmail" name="email" placeholder="you@example.com" required>
          </div>

          <div class="form-group">
            <label for="regPassword">Password</label>
            <input type="password" id="regPassword" name="password" placeholder="Minimum 6 characters" required minlength="6">
            <div class="password-strength">
              <div class="password-strength-bar" id="strengthBar"></div>
            </div>
          </div>

          <button type="submit" class="btn">Create Account</button>
        </form>

        <div id="registerFeedback" class="auth-feedback"></div>

        <div class="auth-link">
          Already have an account? <a href="login.php">Sign in</a>
        </div>
        
        <div class="auth-link">
          <a href="index.php">← Back to Home</a>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const registerForm = document.getElementById("registerFormElem");
      const feedbackEl = document.getElementById("registerFeedback");
      const passwordInput = document.getElementById("regPassword");
      const strengthBar = document.getElementById("strengthBar");

      // Password strength indicator
      passwordInput.addEventListener('input', () => {
        const password = passwordInput.value;
        let strength = 0;

        if (password.length >= 6) strength++;
        if (password.length >= 10) strength++;
        if (/[A-Z]/.test(password) && /[a-z]/.test(password)) strength++;
        if (/\d/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;

        strengthBar.className = 'password-strength-bar';
        if (strength <= 2) {
          strengthBar.classList.add('weak');
        } else if (strength <= 3) {
          strengthBar.classList.add('medium');
        } else {
          strengthBar.classList.add('strong');
        }
      });

      registerForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        feedbackEl.textContent = "";
        feedbackEl.style.display = 'none';

        const submitBtn = registerForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.disabled = true;
        submitBtn.textContent = 'Creating account...';
        
        const formData = new FormData(registerForm);

        try {
          const response = await fetch(registerForm.action, {
            method: 'POST',
            body: formData
          });

          const result = await response.json();

          if (result.success) {
            feedbackEl.className = 'auth-feedback success';
            feedbackEl.textContent = '✓ Registration successful! Redirecting to login...';
            feedbackEl.style.display = 'block';
            setTimeout(() => window.location.href = "login.php", 2000);
          } else {
            feedbackEl.className = 'auth-feedback error';
            feedbackEl.textContent = result.message || 'Registration failed. Try again.';
            feedbackEl.style.display = 'block';
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
          }
        } catch (error) {
          feedbackEl.className = 'auth-feedback error';
          feedbackEl.textContent = 'Connection error. Please try again.';
          feedbackEl.style.display = 'block';
          submitBtn.disabled = false;
          submitBtn.textContent = originalText;
        }
      });
    });
  </script>

</body>
</html>
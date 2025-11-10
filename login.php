<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Stockify</title>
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
        <h2>Welcome Back</h2>
        <form id="loginForm" action="backend/login_user.php" method="POST">
          <div class="form-group">
            <label for="loginEmail">Email Address</label>
            <input type="email" id="loginEmail" name="email" placeholder="you@example.com" required>
          </div>

          <div class="form-group">
            <label for="loginPassword">Password</label>
            <input type="password" id="loginPassword" name="password" placeholder="Enter your password" required>
          </div>

          <button type="submit" class="btn">Sign In</button>
        </form>

        <div id="loginFeedback" class="auth-feedback"></div>

        <div class="auth-link">
          Don't have an account? <a href="register.php">Create one</a>
        </div>
        
        <div class="auth-link">
          <a href="index.php">← Back to Home</a>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const loginForm = document.getElementById("loginForm");
      const feedbackEl = document.getElementById("loginFeedback");

      loginForm.addEventListener("submit", async (e) => {
        e.preventDefault();

        const formData = new FormData(loginForm);
        const data = Object.fromEntries(formData.entries());

        // Show loading state
        const submitBtn = loginForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.disabled = true;
        submitBtn.textContent = 'Signing in...';

        try {
          const response = await fetch(loginForm.action, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
          });

          const result = await response.json();

          if(result.success) {
            feedbackEl.className = 'auth-feedback success';
            feedbackEl.textContent = '✓ Login successful! Redirecting...';
            feedbackEl.style.display = 'block';
            setTimeout(() => {
              window.location.href = result.redirect || 'my_account.php';
            }, 1500);
          } else {
            feedbackEl.className = 'auth-feedback error';
            feedbackEl.textContent = result.message || 'Invalid email or password';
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
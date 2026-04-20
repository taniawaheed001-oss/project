<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Teacher Login - Smart ELearning</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #E0BBE4, #F3E5F5);
      padding: 20px;
    }

    .teacher-login-container {
      width: 100%;
      max-width: 450px;
    }

    .teacher-login-card {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 24px;
      box-shadow: 0 12px 30px rgba(186, 104, 200, 0.25);
      padding: 40px 30px;
      text-align: center;
    }

    .back-link {
      text-align: left;
      margin-bottom: 20px;
    }

    .back-link a {
      color: #444;
      text-decoration: none;
      font-size: 14px;
      font-weight: 500;
    }

    .back-link a:hover {
      color: #BA68C8;
    }

    .teacher-avatar {
      width: 90px;
      height: 90px;
      border-radius: 50%;
      background: #F3E5F5;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0 auto 20px;
      font-size: 42px;
      color: #BA68C8;
    }

    .teacher-title {
      font-size: 28px;
      font-weight: 700;
      color: #222;
      margin-bottom: 8px;
      letter-spacing: 1px;
    }

    .teacher-subtitle {
      font-size: 14px;
      color: #666;
      margin-bottom: 30px;
    }

    .input-group {
      margin-bottom: 18px;
      text-align: left;
    }

    .input-group label {
      display: block;
      margin-bottom: 8px;
      font-size: 14px;
      font-weight: 500;
      color: #444;
    }

    .input-wrapper {
      position: relative;
    }

    .input-wrapper span {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #BA68C8;
      font-size: 18px;
    }

    .input-wrapper input {
      width: 100%;
      padding: 14px 14px 14px 45px;
      border: 1px solid #ddd;
      border-radius: 16px;
      outline: none;
      font-size: 15px;
      transition: all 0.3s ease;
    }

    .input-wrapper input:focus {
      border-color: #BA68C8;
      box-shadow: 0 0 8px rgba(186, 104, 200, 0.3);
    }

    .login-btn {
      width: 100%;
      height: 52px;
      border: none;
      border-radius: 16px;
      background: #BA68C8;
      color: white;
      font-size: 16px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 10px;
    }

    .login-btn:hover {
      background: #a855b7;
      transform: translateY(-2px);
    }

    .login-btn:disabled {
      opacity: 0.7;
      cursor: not-allowed;
    }

    .message {
      display: none;
      padding: 12px;
      border-radius: 10px;
      margin-bottom: 18px;
      text-align: left;
      font-size: 14px;
    }

    .error-message {
      background: #ffebee;
      color: #d32f2f;
    }

    .success-message {
      background: #e8f5e9;
      color: #2e7d32;
    }

    @media (max-width: 480px) {
      .teacher-login-card {
        padding: 30px 20px;
      }

      .teacher-title {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>

  <div class="teacher-login-container">
    <div class="teacher-login-card">

      <div class="back-link">
        <a href="index.php">← Back to Home</a>
      </div>

      <div class="teacher-avatar">
        🎓
      </div>

      <div class="teacher-title">Teacher Portal</div>
      <div class="teacher-subtitle">Sign in to manage your classes</div>

      <div class="message error-message" id="errorMessage"></div>
      <div class="message success-message" id="successMessage"></div>

      <form id="teacherLoginForm">
        <div class="input-group">
          <label for="email">Email Address</label>
          <div class="input-wrapper">
            <span>📧</span>
            <input type="email" id="email" placeholder="Enter your email address">
          </div>
        </div>

        <div class="input-group">
          <label for="password">Password</label>
          <div class="input-wrapper">
            <span>🔒</span>
            <input type="password" id="password" placeholder="Enter your password">
          </div>
        </div>

        <button type="submit" class="login-btn" id="loginBtn">Login</button>
      </form>

    </div>
  </div>

  <script>
    const teacherLoginForm = document.getElementById('teacherLoginForm');
    const loginBtn = document.getElementById('loginBtn');
    const errorMessage = document.getElementById('errorMessage');
    const successMessage = document.getElementById('successMessage');

    teacherLoginForm.addEventListener('submit', function(e) {
      e.preventDefault();

      const email = document.getElementById('email').value.trim();
      const password = document.getElementById('password').value.trim();

      errorMessage.style.display = 'none';
      successMessage.style.display = 'none';

      if (email === '' || password === '') {
        errorMessage.style.display = 'block';
        errorMessage.innerText = 'Please fill in all fields.';
        return;
      }

      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      if (!emailPattern.test(email)) {
        errorMessage.style.display = 'block';
        errorMessage.innerText = 'Please enter a valid email address.';
        return;
      }

      if (password.length < 6) {
        errorMessage.style.display = 'block';
        errorMessage.innerText = 'Password must be at least 6 characters long.';
        return;
      }

      loginBtn.disabled = true;
      loginBtn.innerText = 'Authenticating...';

      setTimeout(() => {
        successMessage.style.display = 'block';
        successMessage.innerText = 'Login successful! Redirecting...';

        loginBtn.disabled = false;
        loginBtn.innerText = 'Login';

        setTimeout(() => {
          window.location.href = 'teacher_welcome.php';
        }, 1500);
      }, 2000);
    });
  </script>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Sign Up - Smart ELearning</title>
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

    .signup-container {
      width: 100%;
      max-width: 450px;
    }

    .signup-card {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 20px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
      padding: 35px 30px;
      text-align: center;
    }

    .page-title {
      font-size: 24px;
      font-weight: 700;
      color: #333;
      margin-bottom: 25px;
    }

    .signup-icon {
      width: 90px;
      height: 90px;
      background: #BA68C8;
      border-radius: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0 auto 20px;
      font-size: 40px;
      color: #fff;
    }

    .signup-heading {
      font-size: 24px;
      font-weight: 700;
      color: #222;
      margin-bottom: 20px;
    }

    .input-group {
      margin-bottom: 16px;
      text-align: left;
    }

    .input-group label {
      display: block;
      margin-bottom: 8px;
      font-size: 14px;
      color: #444;
      font-weight: 500;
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
      border: 1px solid #d8d8d8;
      border-radius: 12px;
      outline: none;
      font-size: 15px;
      transition: all 0.3s ease;
    }

    .input-wrapper input:focus {
      border-color: #BA68C8;
      box-shadow: 0 0 8px rgba(186, 104, 200, 0.3);
    }

    .gender-box {
      border: 1px solid #d8d8d8;
      border-radius: 12px;
      padding: 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 16px;
      flex-wrap: wrap;
      gap: 10px;
    }

    .gender-title {
      display: flex;
      align-items: center;
      gap: 8px;
      color: #555;
      font-weight: 500;
    }

    .gender-options {
      display: flex;
      gap: 15px;
      flex-wrap: wrap;
    }

    .gender-options label {
      display: flex;
      align-items: center;
      gap: 5px;
      cursor: pointer;
      color: #444;
      font-size: 14px;
    }

    .gender-options input[type="radio"] {
      accent-color: #BA68C8;
    }

    .signup-btn {
      width: 100%;
      border: none;
      background: #BA68C8;
      color: #fff;
      padding: 14px;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 8px;
    }

    .signup-btn:hover {
      background: #a855b7;
      transform: translateY(-2px);
    }

    .signup-btn:disabled {
      opacity: 0.7;
      cursor: not-allowed;
    }

    .message {
      display: none;
      padding: 12px;
      border-radius: 10px;
      margin-bottom: 16px;
      font-size: 14px;
      text-align: left;
    }

    .error-message {
      background: #ffebee;
      color: #d32f2f;
    }

    .success-message {
      background: #e8f5e9;
      color: #2e7d32;
    }

    .bottom-link {
      margin-top: 18px;
      font-size: 14px;
    }

    .bottom-link a {
      color: #BA68C8;
      text-decoration: none;
      font-weight: 600;
    }

    .bottom-link a:hover {
      text-decoration: underline;
    }

    @media (max-width: 480px) {
      .signup-card {
        padding: 25px 20px;
      }

      .page-title {
        font-size: 20px;
      }

      .signup-heading {
        font-size: 22px;
      }

      .gender-box {
        flex-direction: column;
        align-items: flex-start;
      }
    }
  </style>
</head>
<body>

  <div class="signup-container">
    <div class="signup-card">
      <div class="page-title">Activate your Smart Journey!</div>

      <div class="signup-icon">👤</div>

      <div class="signup-heading">Create your account</div>

      <div class="message error-message" id="errorMessage"></div>
      <div class="message success-message" id="successMessage"></div>

      <form id="signupForm">
        <div class="input-group">
          <label for="name">Name</label>
          <div class="input-wrapper">
            <span>👤</span>
            <input type="text" id="name" placeholder="Enter your full name">
          </div>
        </div>

        <div class="gender-box">
          <div class="gender-title">
            <span>⚧</span>
            <span>Gender:</span>
          </div>

          <div class="gender-options">
            <label>
              <input type="radio" name="gender" value="male" checked>
              Male
            </label>

            <label>
              <input type="radio" name="gender" value="female">
              Female
            </label>

            <label>
              <input type="radio" name="gender" value="other">
              Other
            </label>
          </div>
        </div>

        <div class="input-group">
          <label for="email">Email</label>
          <div class="input-wrapper">
            <span>📧</span>
            <input type="email" id="email" placeholder="Enter your email">
          </div>
        </div>

        <div class="input-group">
          <label for="password">Password</label>
          <div class="input-wrapper">
            <span>🔒</span>
            <input type="password" id="password" placeholder="Enter your password">
          </div>
        </div>

        <button type="submit" class="signup-btn" id="signupBtn">Sign Up</button>
      </form>

      <div class="bottom-link">
        Already have an account? <a href="login.php">Login</a>
      </div>
    </div>
  </div>

  <script>
    const signupForm = document.getElementById('signupForm');
    const signupBtn = document.getElementById('signupBtn');
    const errorMessage = document.getElementById('errorMessage');
    const successMessage = document.getElementById('successMessage');

    signupForm.addEventListener('submit', function(e) {
      e.preventDefault();

      const name = document.getElementById('name').value.trim();
      const email = document.getElementById('email').value.trim();
      const password = document.getElementById('password').value.trim();
      const gender = document.querySelector('input[name="gender"]:checked').value;

      errorMessage.style.display = 'none';
      successMessage.style.display = 'none';

      if (name === '' || email === '' || password === '') {
        errorMessage.style.display = 'block';
        errorMessage.innerText = 'Please fill all fields.';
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

      signupBtn.disabled = true;
      signupBtn.innerText = 'Creating...';

      setTimeout(() => {
        successMessage.style.display = 'block';
        successMessage.innerText = 'Account created successfully! Redirecting...';

        signupBtn.disabled = false;
        signupBtn.innerText = 'Sign Up';

        console.log({
          name: name,
          email: email,
          gender: gender
        });

        setTimeout(() => {
          window.location.href = 'welcome.php';
        }, 1500);
      }, 2000);
    });
  </script>

</body>
</html>


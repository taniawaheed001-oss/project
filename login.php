<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login </title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <<i class="fa fa-linkedin-square" aria-hidden="true"></i> href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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

        .login-container {
            width: 100%;
            max-width: 420px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            padding: 35px 30px;
            text-align: center;
        }

        .top-heading {
            margin-bottom: 25px;
        }

        .top-heading h1 {
            font-size: 24px;
            color: #333;
            font-weight: 600;
        }

        .login-icon {
            width: 90px;
            height: 90px;
            background: #BA68C8;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px;
            font-size: 40px;
            color: white;
        }

        .login-title {
            font-size: 26px;
            font-weight: 700;
            color: #222;
            margin-bottom: 25px;
        }

        .input-group {
            margin-bottom: 18px;
            text-align: left;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: #444;
            font-size: 14px;
            font-weight: 500;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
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

        .login-btn {
            width: 100%;
            background: #BA68C8;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .login-btn:hover {
            background: #a855b7;
            transform: translateY(-2px);
        }

        .login-btn:active {
            transform: scale(0.98);
        }

        .extra-links {
            margin-top: 18px;
        }

        .extra-links a {
            display: block;
            margin: 10px 0;
            color: #BA68C8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .extra-links a:hover {
            color: #8e44ad;
            text-decoration: underline;
        }

        .error-message {
            display: none;
            background: #ffebee;
            color: #d32f2f;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .success-message {
            display: none;
            background: #e8f5e9;
            color: #2e7d32;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 25px 20px;
            }

            .top-heading h1 {
                font-size: 20px;
            }

            .login-title {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-card">
            <div class="top-heading">
                <h1>Continue your Smart Journey!</h1>
            </div>

            <div class="login-icon">
                🔒
            </div>

            <h2 class="login-title">Student Login</h2>

            <div class="error-message" id="errorMessage"></div>
            <div class="success-message" id="successMessage"></div>

            <form id="loginForm">
                <div class="input-group">
                    <label for="email">Email</label>
                    <div class="input-wrapper">
                        <i>📧</i>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <i>🔑</i>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>
                </div>

                <button type="submit" class="login-btn" id="loginBtn">
                    Login
                </button>
            </form>

            <div class="extra-links">
                <a href="signup.php">Don't have an account? Sign Up</a>
                <a href="teacher_login.php">Login as Teacher</a>
            </div>
        </div>
    </div>

    <script>
        const loginForm = document.getElementById('loginForm');
        const loginBtn = document.getElementById('loginBtn');
        const errorMessage = document.getElementById('errorMessage');
        const successMessage = document.getElementById('successMessage');

        loginForm.addEventListener('submit', function(event) {
            event.preventDefault();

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

            loginBtn.innerText = 'Authenticating...';
            loginBtn.disabled = true;

            setTimeout(() => {
                successMessage.style.display = 'block';
                successMessage.innerText = 'Login successful! Redirecting...';

                loginBtn.innerText = 'Login';
                loginBtn.disabled = false;

                setTimeout(() => {
                    window.location.href = 'welcome.php';
                }, 1500);
            }, 2000);
        });
    </script>

</body>
</html>

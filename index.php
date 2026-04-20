<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Smart ELearning</title>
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
      background: linear-gradient(135deg, #E0BBE4, #F3E5F5);
      min-height: 100vh;
      color: #333;
    }

    header {
      width: 100%;
      padding: 20px 8%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: fixed;
      top: 0;
      left: 0;
      z-index: 1000;
      background: rgba(255,255,255,0.2);
      backdrop-filter: blur(10px);
    }

    .logo {
      font-size: 28px;
      font-weight: 700;
      color: #8e44ad;
    }

    nav a {
      text-decoration: none;
      color: #333;
      margin-left: 25px;
      font-weight: 500;
      transition: 0.3s ease;
    }

    nav a:hover {
      color: #BA68C8;
    }

    .hero {
      display: flex;
      align-items: center;
      justify-content: space-between;
      min-height: 100vh;
      padding: 120px 8% 60px;
      gap: 50px;
      flex-wrap: wrap;
    }

    .hero-text {
      flex: 1;
      min-width: 300px;
    }

    .hero-text h1 {
      font-size: 55px;
      line-height: 1.2;
      margin-bottom: 20px;
      color: #2d2d2d;
    }

    .hero-text h1 span {
      color: #BA68C8;
    }

    .hero-text p {
      font-size: 18px;
      line-height: 1.8;
      color: #555;
      margin-bottom: 35px;
      max-width: 600px;
    }

    .hero-buttons {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }

    .btn {
      padding: 14px 28px;
      border-radius: 12px;
      text-decoration: none;
      font-size: 16px;
      font-weight: 600;
      transition: 0.3s ease;
      display: inline-block;
    }

    .btn-primary {
      background: #BA68C8;
      color: white;
      box-shadow: 0 8px 20px rgba(186, 104, 200, 0.3);
    }

    .btn-primary:hover {
      background: #a855b7;
      transform: translateY(-3px);
    }

    .btn-secondary {
      border: 2px solid #BA68C8;
      color: #BA68C8;
      background: transparent;
    }

    .btn-secondary:hover {
      background: #BA68C8;
      color: white;
      transform: translateY(-3px);
    }

    .hero-image {
      flex: 1;
      min-width: 300px;
      text-align: center;
    }

    .hero-image img {
      width: 100%;
      max-width: 500px;
      animation: floatImage 4s ease-in-out infinite;
    }

    @keyframes floatImage {
      0% {
        transform: translateY(0px);
      }
      50% {
        transform: translateY(-15px);
      }
      100% {
        transform: translateY(0px);
      }
    }

    .features {
      padding: 80px 8%;
      background: rgba(255,255,255,0.4);
    }

    .section-title {
      text-align: center;
      margin-bottom: 50px;
    }

    .section-title h2 {
      font-size: 40px;
      color: #2d2d2d;
      margin-bottom: 10px;
    }

    .section-title p {
      color: #666;
      font-size: 16px;
    }

    .feature-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
    }

    .feature-card {
      background: rgba(255,255,255,0.9);
      padding: 30px 25px;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
      text-align: center;
      transition: 0.3s ease;
    }

    .feature-card:hover {
      transform: translateY(-8px);
    }

    .feature-card .icon {
      font-size: 45px;
      margin-bottom: 20px;
    }

    .feature-card h3 {
      font-size: 22px;
      margin-bottom: 12px;
      color: #333;
    }

    .feature-card p {
      color: #666;
      line-height: 1.7;
      font-size: 15px;
    }

    footer {
      text-align: center;
      padding: 25px;
      background: rgba(255,255,255,0.3);
      color: #555;
      font-size: 14px;
    }

    @media (max-width: 900px) {
      .hero {
        flex-direction: column-reverse;
        text-align: center;
      }

      .hero-buttons {
        justify-content: center;
      }

      .hero-text h1 {
        font-size: 40px;
      }

      header {
        flex-direction: column;
        gap: 15px;
      }
    }
  </style>
</head>
<body>

  <header>
    <div class="logo">Smart ELearning</div>

    <nav>
      <a href="index.php">Home</a>
      <a href="#features">Features</a>
      <a href="login.php">Login</a>
      <a href="signup.php">Sign Up</a>
    </nav>
  </header>

  <section class="hero">
    <div class="hero-text">
      <h1>Learn Smarter With <span>Smart ELearning</span></h1>
      <p>
        Join a modern online learning platform designed for students and teachers.
        Access courses, quizzes, class discussions, progress tracking, and much more
        with an engaging and user-friendly experience.
      </p>

      <div class="hero-buttons">
        <a href="login.php" class="btn btn-primary">Login</a>
        <a href="signup.php" class="btn btn-secondary">Create Account</a>
      </div>
    </div>

    <div class="hero-image">
      <img src="assets/images/hero-image.png" alt="Smart ELearning Hero Image">
    </div>
  </section>

  <section class="features" id="features">
    <div class="section-title">
      <h2>Why Choose Us?</h2>
      <p>Everything you need for better online learning</p>
    </div>

    <div class="feature-grid">
      <div class="feature-card">
        <div class="icon">📚</div>
        <h3>Interactive Courses</h3>
        <p>Learn through engaging video lessons, notes, and interactive activities.</p>
      </div>

      <div class="feature-card">
        <div class="icon">📝</div>
        <h3>Online Quizzes</h3>
        <p>Take quizzes and assignments to test your understanding instantly.</p>
      </div>

      <div class="feature-card">
        <div class="icon">📈</div>
        <h3>Track Progress</h3>
        <p>Monitor your learning journey with progress reports and analytics.</p>
      </div>

      <div class="feature-card">
        <div class="icon">👨‍🏫</div>
        <h3>Teacher Support</h3>
        <p>Connect with teachers, ask questions, and participate in discussions.</p>
      </div>
    </div>
  </section>

  <footer>
    © 2026 Smart ELearning. All Rights Reserved.
  </footer>

</body>
</html

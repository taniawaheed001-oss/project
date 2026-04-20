
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Home Page - Smart ELearning</title>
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
      padding: 20px;
      color: #333;
    }

    .container {
      max-width: 1200px;
      margin: auto;
    }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      flex-wrap: wrap;
      gap: 15px;
    }

    .welcome-text h1 {
      font-size: 32px;
      font-weight: 700;
      color: #222;
    }

    .profile-avatar {
      width: 55px;
      height: 55px;
      border-radius: 50%;
      overflow: hidden;
      border: 3px solid #BA68C8;
      cursor: pointer;
      background: white;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .profile-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .profile-avatar span {
      font-size: 26px;
      color: #BA68C8;
    }

    .hero-image {
      width: 100%;
      border-radius: 20px;
      overflow: hidden;
      margin-bottom: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .hero-image img {
      width: 100%;
      display: block;
    }

    .quote-box {
      background: rgba(255,255,255,0.9);
      padding: 18px;
      border-radius: 16px;
      font-style: italic;
      font-weight: 500;
      margin-bottom: 30px;
      box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    }

    .section-title {
      font-size: 24px;
      font-weight: 600;
      margin-bottom: 20px;
      color: #222;
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 18px;
    }

    .feature-card {
      background: linear-gradient(135deg, #ffffff, #FCE4EC);
      border-radius: 20px;
      padding: 30px 20px;
      text-align: center;
      text-decoration: none;
      color: #333;
      transition: all 0.3s ease;
      box-shadow: 0 8px 20px rgba(186, 104, 200, 0.1);
    }

    .feature-card:hover {
      transform: translateY(-6px) scale(1.04);
      background: linear-gradient(135deg, #BA68C8, #E1BEE7);
      color: white;
      box-shadow: 0 12px 24px rgba(186, 104, 200, 0.3);
    }

    .feature-card .icon {
      font-size: 42px;
      margin-bottom: 12px;
    }

    .feature-card h3 {
      font-size: 17px;
      font-weight: 600;
    }

    .logout-section {
      text-align: center;
      margin-top: 40px;
    }

    .logout-btn {
      background: #ff5252;
      color: white;
      text-decoration: none;
      padding: 14px 28px;
      border-radius: 14px;
      font-weight: 600;
      display: inline-block;
      transition: 0.3s ease;
    }

    .logout-btn:hover {
      background: #e53935;
      transform: translateY(-2px);
    }

    @media (max-width: 768px) {
      .welcome-text h1 {
        font-size: 24px;
      }

      .features-grid {
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
      }
    }
  </style>
</head>
<body>

  <div class="container">

    <div class="top-bar">
      <div class="welcome-text">
        <h1>Hi, Student 👋</h1>
      </div>

      <a href="profile.php" class="profile-avatar">
        <img src="assets/images/profile.png" alt="Profile Photo">
      </a>
    </div>

    <div class="hero-image">
      <img src="assets/images/homepage.png" alt="Homepage Banner">
    </div>

    <div class="quote-box" id="quoteBox">
      “Push yourself, because no one else is going to do it for you.”
    </div>

    <div class="section-title">🚀 Explore Features</div>

    <div class="features-grid">
      <a href="student_summary.php" class="feature-card">
        <div class="icon">📄</div>
        <h3>Summarize</h3>
      </a>

      <a href="notes.php" class="feature-card">
        <div class="icon">📝</div>
        <h3>Short Notes</h3>
      </a>

      <a href="join_class.php" class="feature-card">
        <div class="icon">📥</div>
        <h3>Join Class</h3>
      </a>

      <a href="student_quiz.php" class="feature-card">
        <div class="icon">❓</div>
        <h3>Quiz</h3>
      </a>

      <a href="progress.php" class="feature-card">
        <div class="icon">📊</div>
        <h3>Progress</h3>
      </a>
    </div>

    <div class="logout-section">
      <a href="login.php" class="logout-btn">Logout</a>
    </div>

  </div>

  <script>
    const quotes = [
      '“Push yourself, because no one else is going to do it for you.”',
      '“Success doesn’t just find you. You have to go out and get it.”',
      '“Dream it. Wish it. Do it.”',
      '“Great things never come from comfort zones.”',
      '“The harder you work for something, the greater you’ll feel when you achieve it.”'
    ];

    const randomQuote = quotes[Math.floor(Math.random() * quotes.length)];
    document.getElementById('quoteBox').innerText = randomQuote;
  </script>

</body>
</html>

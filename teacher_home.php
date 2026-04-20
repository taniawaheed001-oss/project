
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Teacher Home - Smart ELearning</title>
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

    .container {
      max-width: 1200px;
      margin: auto;
      padding: 20px;
    }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .welcome-title {
      font-size: 32px;
      font-weight: 700;
      color: #222;
    }

    .logout-btn {
      background: white;
      border: none;
      padding: 12px 18px;
      border-radius: 12px;
      cursor: pointer;
      font-size: 14px;
      font-weight: 600;
      color: #333;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      transition: 0.3s ease;
    }

    .logout-btn:hover {
      background: #f5f5f5;
    }

    .hero-image {
      width: 100%;
      border-radius: 24px;
      overflow: hidden;
      margin-bottom: 20px;
    }

    .hero-image img {
      width: 100%;
      display: block;
    }

    .quote-card {
      background: rgba(255,255,255,0.5);
      border: 1px solid rgba(255,255,255,0.8);
      border-radius: 16px;
      padding: 20px;
      text-align: center;
      font-style: italic;
      font-weight: 500;
      margin-bottom: 30px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    }

    .section-title {
      font-size: 24px;
      font-weight: 700;
      margin-bottom: 20px;
      color: #222;
    }

    .tools-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .tool-card {
      background: white;
      border-radius: 24px;
      padding: 30px 20px;
      text-align: center;
      text-decoration: none;
      color: #333;
      box-shadow: 0 8px 20px rgba(186, 104, 200, 0.08);
      transition: 0.3s ease;
    }

    .tool-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 14px 26px rgba(186, 104, 200, 0.2);
    }

    .tool-icon {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: #F3E5F5;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0 auto 14px;
      font-size: 30px;
      color: #BA68C8;
    }

    .tool-card h3 {
      font-size: 16px;
      font-weight: 600;
      color: #222;
    }

    @media (max-width: 768px) {
      .welcome-title {
        font-size: 24px;
      }

      .top-bar {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
      }
    }
  </style>
</head>
<body>

  <div class="container">

    <div class="top-bar">
      <div class="welcome-title">Welcome, Teacher 👩‍🏫</div>
      <button class="logout-btn" onclick="logoutConfirm()">Logout</button>
    </div>

    <div class="hero-image">
      <img src="assets/images/teacherhome.png" alt="Teacher Home Banner">
    </div>

    <div class="quote-card" id="quoteCard">
      "It takes a big heart to help shape little minds."
    </div>

    <div class="section-title">👩‍🏫 Teacher Tools</div>

    <div class="tools-grid">
      <a href="teacher_summary.php" class="tool-card">
        <div class="tool-icon">📄</div>
        <h3>Upload / Summaries</h3>
      </a>

      <a href="student_progress.php" class="tool-card">
        <div class="tool-icon">📊</div>
        <h3>Student Progress</h3>
      </a>

      <a href="teacher_create_class.php" class="tool-card">
        <div class="tool-icon">🏫</div>
        <h3>Online Class</h3>
      </a>
    </div>

  </div>

  <script>
    const teacherQuotes = [
      'It takes a big heart to help shape little minds.',
      'Teaching is the one profession that creates all other professions.',
      'The art of teaching is the art of assisting discovery.',
      'A teacher affects eternity; they can never tell where their influence stops.',
      'To teach is to touch a life forever.',
      'Teachers plant the seeds of knowledge that last a lifetime.',
      'Behind every successful person is a teacher who believed in them.',
      'Teaching is the greatest act of optimism.',
      'Education is not the filling of a pail, but the lighting of a fire.',
      'You may never know the value of a moment until it becomes a memory.'
    ];

    const randomQuote = teacherQuotes[Math.floor(Math.random() * teacherQuotes.length)];
    document.getElementById('quoteCard').innerText = '"' + randomQuote + '"';

    function logoutConfirm() {
      const confirmLogout = confirm('Are you sure you want to sign out?');

      if (confirmLogout) {
        window.location.href = 'teacher_login';
        }
    }

  
   function logoutConfirm() {
    const confirmLogout = confirm("Are you sure you want to logout?");

    if (confirmLogout) {
      window.location.href = "index.php";
    }
   }

  </script>

</body>
</html>

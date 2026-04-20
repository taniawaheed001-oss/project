<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quiz</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      min-height: 100vh;
      background: linear-gradient(to bottom right, #E0BBE4, #F3E5F5);
      overflow-x: hidden;
      position: relative;
    }

    .circle-top {
      position: absolute;
      top: -50px;
      left: -40px;
      width: 120px;
      height: 120px;
      background: #AB47BC;
      border-radius: 50%;
      z-index: 0;
    }

    .square-right {
      position: absolute;
      top: 100px;
      right: -40px;
      width: 60px;
      height: 60px;
      background: #6A1B9A;
      transform: rotate(45deg);
      z-index: 0;
    }

    .bottom-shape {
      position: absolute;
      bottom: -60px;
      left: -30px;
      width: 100px;
      height: 100px;
      background: #7B1FA2;
      border-radius: 18px;
      transform: rotate(25deg);
      z-index: 0;
    }

    .container {
      position: relative;
      z-index: 1;
      max-width: 1200px;
      margin: auto;
      padding: 30px 24px 60px;
    }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .page-title {
      font-size: 28px;
      font-weight: 700;
      color: #2d1b35;
    }

    .back-btn {
      text-decoration: none;
      background: #AB47BC;
      color: white;
      padding: 10px 18px;
      border-radius: 10px;
      font-weight: 600;
      transition: 0.3s;
    }

    .back-btn:hover {
      background: #8E24AA;
    }

    .quiz-image {
      width: 100%;
      max-width: 700px;
      display: block;
      margin: 0 auto 25px;
      border-radius: 20px;
    }

    .heading {
      text-align: center;
      font-size: 28px;
      font-weight: bold;
      color: #6A1B9A;
      margin-bottom: 20px;
    }

    .button-wrapper {
      text-align: center;
      margin-bottom: 20px;
    }

    .toggle-btn {
      background: #AB47BC;
      color: white;
      border: none;
      padding: 14px 28px;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }

    .toggle-btn:hover {
      background: #8E24AA;
      transform: translateY(-2px);
    }

    .quiz-grid {
      display: none;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 16px;
      margin-top: 20px;
    }

    .quiz-card {
      background: linear-gradient(135deg, #F8EAF6, #F8EAF6);
      border-radius: 18px;
      padding: 30px 15px;
      text-align: center;
      font-weight: bold;
      color: #6A1B9A;
      font-size: 15px;
      cursor: pointer;
      box-shadow: 0 4px 10px rgba(0,0,0,0.12);
      transition: all 0.3s ease;
      min-height: 140px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .quiz-card:hover {
      background: linear-gradient(135deg, #AB47BC, #6A1B9A);
      color: white;
      transform: scale(1.05);
      box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }

    .quiz-card i {
      display: block;
      font-size: 28px;
      margin-bottom: 12px;
    }

    .quiz-popup {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: white;
      width: 90%;
      max-width: 500px;
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.25);
      display: none;
      z-index: 999;
      animation: popupFade 0.3s ease;
    }

    .quiz-popup h3 {
      color: #6A1B9A;
      margin-bottom: 15px;
      font-size: 24px;
    }

    .quiz-popup p {
      color: #555;
      margin-bottom: 25px;
      line-height: 1.6;
    }

    .popup-buttons {
      display: flex;
      gap: 12px;
      justify-content: flex-end;
    }

    .popup-btn {
      border: none;
      padding: 12px 20px;
      border-radius: 10px;
      font-weight: 600;
      cursor: pointer;
    }

    .start-btn {
      background: #AB47BC;
      color: white;
    }

    .cancel-btn {
      background: #eee;
      color: #333;
    }

    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.4);
      display: none;
      z-index: 998;
    }

    @keyframes popupFade {
      from {
        opacity: 0;
        transform: translate(-50%, -45%);
      }
      to {
        opacity: 1;
        transform: translate(-50%, -50%);
      }
    }

    @media (max-width: 768px) {
      .page-title {
        font-size: 22px;
      }

      .heading {
        font-size: 22px;
      }

      .quiz-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 500px) {
      .quiz-grid {
        grid-template-columns: 1fr;
      }

      .top-bar {
        flex-direction: column;
        gap: 15px;
      }
    }
  </style>
</head>
<body>

  <div class="circle-top"></div>
  <div class="square-right"></div>
  <div class="bottom-shape"></div>

  <div class="container">
    <div class="top-bar">
      <div class="page-title">Quiz</div>
      <a href="home.php" class="back-btn">Back</a>
    </div>

    <img src="assets/images/quiz.png" alt="Quiz" class="quiz-image">

    <div class="heading">Select subject file to attempt quiz</div>

    <div class="button-wrapper">
      <button class="toggle-btn" onclick="toggleQuizFiles()">
        <i class="fas fa-folder-open"></i> Select File
      </button>
    </div>

    <div class="quiz-grid" id="quizGrid">
      <div class="quiz-card" onclick="openQuizPopup('Computer Networks')">
        <div>
          <i class="fas fa-network-wired"></i>
          Computer Networks
        </div>
      </div>

      <div class="quiz-card" onclick="openQuizPopup('Database Systems')">
        <div>
          <i class="fas fa-database"></i>
          Database Systems
        </div>
      </div>

      <div class="quiz-card" onclick="openQuizPopup('Operating Systems')">
        <div>
          <i class="fas fa-desktop"></i>
          Operating Systems
        </div>
      </div>

      <div class="quiz-card" onclick="openQuizPopup('Artificial Intelligence')">
        <div>
          <i class="fas fa-robot"></i>
          Artificial Intelligence
        </div>
      </div>

      <div class="quiz-card" onclick="openQuizPopup('Data Structures')">
        <div>
          <i class="fas fa-sitemap"></i>
          Data Structures
        </div>
      </div>

      <div class="quiz-card" onclick="openQuizPopup('Software Engineering')">
        <div>
          <i class="fas fa-code"></i>
          Software Engineering
        </div>
      </div>
    </div>
  </div>

  <div class="overlay" id="overlay"></div>

  <div class="quiz-popup" id="quizPopup">
    <h3 id="quizTitle">Quiz Title</h3>
    <p>
      This quiz contains 10 MCQs related to the selected subject.
      Press start to continue to quiz attempt screen.
    </p>

    <div class="popup-buttons">
      <button class="popup-btn cancel-btn" onclick="closeQuizPopup()">Cancel</button>
      <button class="popup-btn start-btn" onclick="startQuiz()">Start Quiz</button>
    </div>
  </div>

  <script>
    let selectedQuiz = '';

    function toggleQuizFiles() {
      const grid = document.getElementById('quizGrid');

      if (grid.style.display === 'grid') {
        grid.style.display = 'none';
      } else {
        grid.style.display = 'grid';
      }
    }

    function openQuizPopup(subject) {
      selectedQuiz = subject;
      document.getElementById('quizTitle').innerText = subject;
      document.getElementById('quizPopup').style.display = 'block';
      document.getElementById('overlay').style.display = 'block';
    }

    function closeQuizPopup() {
      document.getElementById('quizPopup').style.display = 'none';
      document.getElementById('overlay').style.display = 'none';
    }

    function startQuiz() {
      window.location.href = 'attempt_quiz.php?subject=' + encodeURIComponent(selectedQuiz);
    }
  </script>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Attempt Quiz</title>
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
      padding: 20px;
    }

    .top-circle {
      position: absolute;
      top: -50px;
      left: -40px;
      width: 120px;
      height: 120px;
      background: #AB47BC;
      border-radius: 50%;
    }

    .bottom-square {
      position: absolute;
      bottom: -60px;
      left: -30px;
      width: 100px;
      height: 100px;
      background: #7B1FA2;
      border-radius: 16px;
      transform: rotate(20deg);
    }

    .diamond-shape {
      position: absolute;
      top: 80px;
      right: -30px;
      width: 60px;
      height: 60px;
      background: #6A1B9A;
      transform: rotate(45deg);
    }

    .question-icon {
      position: absolute;
      top: 50px;
      right: 20px;
      font-size: 60px;
      color: rgba(255,255,255,0.15);
    }

    .quiz-container {
      max-width: 850px;
      margin: 0 auto;
      position: relative;
      z-index: 2;
    }

    .app-bar {
      padding: 15px 0;
      margin-bottom: 20px;
    }

    .app-bar h1 {
      font-size: 28px;
      color: #000;
      font-weight: 700;
    }

    .timer {
      text-align: center;
      font-size: 22px;
      font-weight: bold;
      margin-bottom: 15px;
      color: green;
      transition: 0.3s;
    }

    .progress-bar {
      width: 100%;
      height: 10px;
      background: rgba(255,255,255,0.4);
      border-radius: 30px;
      overflow: hidden;
      margin-bottom: 25px;
    }

    .progress-fill {
      height: 100%;
      width: 10%;
      background: #6A1B9A;
      border-radius: 30px;
      transition: width 0.3s ease;
    }

    .question-card {
      background: rgba(255,255,255,0.95);
      border-radius: 20px;
      padding: 25px;
      box-shadow: 0 10px 20px rgba(106,27,154,0.15);
    }

    .question-title {
      font-size: 20px;
      font-weight: 600;
      color: #4A148C;
      margin-bottom: 25px;
      line-height: 1.6;
    }

    .option {
      background: #EDE7F6;
      border-radius: 12px;
      padding: 15px 18px;
      margin-bottom: 12px;
      cursor: pointer;
      transition: 0.3s;
      border: 2px solid transparent;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .option:hover {
      background: #D1C4E9;
      transform: translateY(-2px);
    }

    .option.correct {
      background: #C8E6C9;
      border-color: #4CAF50;
      color: #2E7D32;
    }

    .option.wrong {
      background: #FFCDD2;
      border-color: #E53935;
      color: #C62828;
    }

    .feedback {
      margin-top: 15px;
      font-size: 16px;
      font-weight: bold;
    }

    .correct-text {
      color: green;
    }

    .wrong-text {
      color: red;
    }

    .result-modal {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.6);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }

    .result-box {
      background: #F3E5F5;
      width: 90%;
      max-width: 420px;
      border-radius: 20px;
      padding: 30px;
      text-align: center;
      position: relative;
      animation: popup 0.3s ease;
    }

    @keyframes popup {
      from {
        transform: scale(0.8);
        opacity: 0;
      }
      to {
        transform: scale(1);
        opacity: 1;
      }
    }

    .result-box h2 {
      color: #6A1B9A;
      margin-bottom: 15px;
    }

    .result-box p {
      margin-bottom: 10px;
      font-size: 18px;
    }

    .result-buttons {
      margin-top: 20px;
      display: flex;
      justify-content: center;
      gap: 15px;
    }

    .btn {
      padding: 12px 22px;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      font-size: 15px;
      font-weight: 600;
      transition: 0.3s;
    }

    .btn-primary {
      background: #6A1B9A;
      color: white;
    }

    .btn-secondary {
      background: #BA68C8;
      color: white;
    }

    .btn:hover {
      transform: translateY(-2px);
      opacity: 0.9;
    }

    .confetti {
      position: absolute;
      top: -10px;
      left: 50%;
      transform: translateX(-50%);
      font-size: 35px;
      display: none;
    }
  </style>
</head>
<body>

  <div class="top-circle"></div>
  <div class="bottom-square"></div>
  <div class="diamond-shape"></div>
  <div class="question-icon"><i class="fa-regular fa-circle-question"></i></div>

  <div class="quiz-container">
    <div class="app-bar">
      <h1>Quiz</h1>
    </div>

    <div class="timer" id="timer">Time Left: 60 sec</div>

    <div class="progress-bar">
      <div class="progress-fill" id="progressFill"></div>
    </div>

    <div class="question-card">
      <div class="question-title" id="questionTitle"></div>
      <div id="optionsContainer"></div>
      <div class="feedback" id="feedback"></div>
    </div>
  </div>

  <div class="result-modal" id="resultModal">
    <div class="result-box">
      <div class="confetti" id="confetti">🎉 🎊 ✨</div>
      <h2 id="resultTitle">Quiz Completed</h2>
      <p id="scoreText"></p>
      <p id="messageText"></p>

      <div class="result-buttons">
        <button class="btn btn-secondary" onclick="restartQuiz()">Retry</button>
        <button class="btn btn-primary" onclick="window.location.href='student_quiz.php'">OK</button>
      </div>
    </div>
  </div>

  <script>
    const questions = [
      {
        question: "What is HTML mainly used for?",
        options: ["Styling webpages", "Structuring webpages", "Database connection", "Server hosting"],
        correct_answer: "Structuring webpages"
      },
      {
        question: "Which language is used for styling webpages?",
        options: ["HTML", "CSS", "PHP", "SQL"],
        correct_answer: "CSS"
      },
      {
        question: "Which symbol is used for PHP variables?",
        options: ["#", "$", "@", "%"],
        correct_answer: "$"
      },
      {
        question: "Which tag is used for inserting images in HTML?",
        options: ["<image>", "<img>", "<pic>", "<src>"],
        correct_answer: "<img>"
      },
      {
        question: "Which CSS property changes text color?",
        options: ["font-color", "text-color", "color", "background-color"],
        correct_answer: "color"
      }
    ];

    let currentIndex = 0;
    let score = 0;
    let remainingTime = 60;
    let timer;
    let answered = false;

    function loadQuestion() {
      answered = false;
      remainingTime = 60;
      startTimer();

      const question = questions[currentIndex];
      document.getElementById('questionTitle').innerText = `Q${currentIndex + 1}. ${question.question}`;

      const progress = ((currentIndex + 1) / questions.length) * 100;
      document.getElementById('progressFill').style.width = progress + '%';

      const optionsContainer = document.getElementById('optionsContainer');
      optionsContainer.innerHTML = '';

      question.options.forEach(option => {
        const div = document.createElement('div');
        div.className = 'option';
        div.innerHTML = `<span>${option}</span>`;
        div.onclick = () => submitAnswer(option, div);
        optionsContainer.appendChild(div);
      });

      document.getElementById('feedback').innerHTML = '';
    }

    function startTimer() {
      clearInterval(timer);
      updateTimer();

      timer = setInterval(() => {
        remainingTime--;
        updateTimer();

        if (remainingTime <= 0) {
          clearInterval(timer);
          if (!answered) {
            submitAnswer(null, null);
          }
        }
      }, 1000);
    }

    function updateTimer() {
      const timerText = document.getElementById('timer');
      timerText.innerText = `Time Left: ${remainingTime} sec`;

      if (remainingTime > 40) {
        timerText.style.color = 'green';
      } else if (remainingTime > 20) {
        timerText.style.color = 'orange';
      } else {
        timerText.style.color = 'red';
      }
    }

    function submitAnswer(selected, clickedDiv) {
      if (answered) return;

      answered = true;
      clearInterval(timer);

      const question = questions[currentIndex];
      const options = document.querySelectorAll('.option');

      options.forEach(optionDiv => {
        const optionText = optionDiv.innerText.trim();

        if (optionText === question.correct_answer) {
          optionDiv.classList.add('correct');
          optionDiv.innerHTML += ' <i class="fa-solid fa-circle-check"></i>';
        }

        if (selected && optionText === selected && selected !== question.correct_answer) {
          optionDiv.classList.add('wrong');
          optionDiv.innerHTML += ' <i class="fa-solid fa-circle-xmark"></i>';
        }
      });

      const feedback = document.getElementById('feedback');

      if (selected === question.correct_answer) {
        score++;
        feedback.innerHTML = '<span class="correct-text">✅ Correct!</span>';
      } else {
        feedback.innerHTML = `<span class="wrong-text">❌ Wrong! Correct: ${question.correct_answer}</span>`;
      }

      setTimeout(() => {
        currentIndex++;

        if (currentIndex < questions.length) {
          loadQuestion();
        } else {
          showResult();
        }
      }, 1200);
    }

    function showResult() {
      const percent = (score / questions.length) * 100;
      let message = '';
      let emoji = '';

      if (percent > 85) {
        message = 'Excellent work!';
        emoji = '🎉';
        document.getElementById('confetti').style.display = 'block';
      } else if (percent >= 60) {
        message = 'Good try!';
        emoji = '🙂';
      } else {
        message = 'Keep practicing!';
        emoji = '😟';
      }

      document.getElementById('resultTitle').innerText = `${emoji} Quiz Completed`;
      document.getElementById('scoreText').innerText = `Score: ${score} / ${questions.length}`;
      document.getElementById('messageText').innerText = message;
      document.getElementById('resultModal').style.display = 'flex';
    }

    function restartQuiz() {
      currentIndex = 0;
      score = 0;
      remainingTime = 60;
      answered = false;
      document.getElementById('confetti').style.display = 'none';
      document.getElementById('resultModal').style.display = 'none';
      loadQuestion();
    }

    loadQuestion();
  </script>

</body>
</html>

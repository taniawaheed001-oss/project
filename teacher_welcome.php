
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Teacher Welcome - Smart ELearning</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Kaushan+Script&display=swap" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: #F3E5F5;
      overflow: hidden;
      height: 100vh;
      font-family: 'Poppins', sans-serif;
      position: relative;
    }

    .floating-icon {
      position: absolute;
      color: rgba(106, 27, 154, 0.15);
      animation: float 6s ease-in-out infinite;
      user-select: none;
    }

    @keyframes float {
      0% {
        transform: translateY(0px);
      }
      50% {
        transform: translateY(-20px);
      }
      100% {
        transform: translateY(0px);
      }
    }

    .center-content {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      text-align: center;
      z-index: 10;
      width: 90%;
    }

    .center-content img {
      width: 100%;
      max-width: 280px;
      margin-bottom: 25px;
      animation: fadeIn 1.5s ease;
    }

    .typing-text {
      font-family: 'Kaushan Script', cursive;
      font-size: 32px;
      color: #6A1B9A;
      white-space: nowrap;
      overflow: hidden;
      border-right: 3px solid #6A1B9A;
      width: 0;
      margin: auto;
      animation: typing 3s steps(30, end) forwards, blink 0.7s infinite;
    }

    @keyframes typing {
      from {
        width: 0;
      }
      to {
        width: 100%;
      }
    }

    @keyframes blink {
      50% {
        border-color: transparent;
      }
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: scale(0.8);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    @media (max-width: 768px) {
      .typing-text {
        font-size: 24px;
      }

      .center-content img {
        max-width: 220px;
      }
    }
  </style>
</head>
<body>

  <div class="floating-icon" style="top: 8%; left: 10%; font-size: 40px;">🎓</div>
  <div class="floating-icon" style="top: 15%; left: 75%; font-size: 50px;">🤖</div>
  <div class="floating-icon" style="top: 30%; left: 45%; font-size: 60px;">✨</div>
  <div class="floating-icon" style="top: 55%; left: 12%; font-size: 45px;">📚</div>
  <div class="floating-icon" style="top: 70%; left: 70%; font-size: 55px;">🏫</div>
  <div class="floating-icon" style="top: 82%; left: 30%; font-size: 45px;">🧠</div>
  <div class="floating-icon" style="top: 40%; left: 85%; font-size: 40px;">💡</div>

  <div class="center-content">
    <img src="assets/images/teacher.png" alt="Teacher Welcome Image">
    <div class="typing-text">Welcome to Smart ELearning</div>
  </div>

  <script>
    setTimeout(function() {
      window.location.href = 'teacher_home.php';
    }, 5000);
  </script>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Students Progress</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background: linear-gradient(135deg, #E0BBE4, #F3E5F5);
      min-height: 100vh;
      padding: 30px;
    }

    .container {
      max-width: 1100px;
      margin: auto;
    }

    .page-title {
      background: #BA68C8;
      color: white;
      padding: 18px 25px;
      border-radius: 18px;
      font-size: 28px;
      font-weight: bold;
      margin-bottom: 25px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .student-card {
      background: white;
      border-radius: 18px;
      margin-bottom: 20px;
      overflow: hidden;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .student-header {
      padding: 20px;
      background: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      cursor: pointer;
      border-bottom: 1px solid #f0f0f0;
    }

    .student-email {
      font-size: 18px;
      font-weight: bold;
      color: #6A1B9A;
    }

    .toggle-icon {
      color: #BA68C8;
      font-size: 18px;
      transition: 0.3s;
    }

    .progress-list {
      display: none;
      padding: 16px;
      background: #faf7fb;
    }

    .progress-item {
      background: white;
      border-radius: 14px;
      padding: 14px;
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      gap: 14px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .percentage-circle {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      font-weight: bold;
      color: #333;
    }

    .progress-details {
      flex: 1;
    }

    .quiz-title {
      font-size: 16px;
      font-weight: bold;
      color: #BA68C8;
      margin-bottom: 5px;
    }

    .score-text {
      color: #444;
      font-size: 14px;
    }

    .chart-icon {
      font-size: 26px;
    }

    .green {
      background: rgba(76, 175, 80, 0.15);
      color: #4CAF50;
    }

    .orange {
      background: rgba(255, 152, 0, 0.15);
      color: #FF9800;
    }

    .red {
      background: rgba(244, 67, 54, 0.15);
      color: #F44336;
    }

    .empty-message {
      background: white;
      padding: 40px;
      border-radius: 18px;
      text-align: center;
      color: #666;
      font-size: 18px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    @media (max-width: 768px) {
      body {
        padding: 15px;
      }

      .student-header {
        flex-direction: row;
      }

      .progress-item {
        flex-direction: column;
        align-items: flex-start;
      }

      .chart-icon {
        align-self: flex-end;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="page-title">
    Students Progress
  </div>

  <!-- Student Card 1 -->
  <div class="student-card">
    <div class="student-header" onclick="toggleProgress(this)">
      <div class="student-email">student1@gmail.com</div>
      <i class="fas fa-chevron-down toggle-icon"></i>
    </div>

    <div class="progress-list">
      <div class="progress-item">
        <div class="percentage-circle green">92%</div>

        <div class="progress-details">
          <div class="quiz-title">Computer Basics Quiz</div>
          <div class="score-text">Score: 23 / 25</div>
        </div>

        <i class="fas fa-chart-bar chart-icon" style="color:#4CAF50;"></i>
      </div>

      <div class="progress-item">
        <div class="percentage-circle orange">68%</div>

        <div class="progress-details">
          <div class="quiz-title">Math Quiz</div>
          <div class="score-text">Score: 17 / 25</div>
        </div>

        <i class="fas fa-chart-bar chart-icon" style="color:#FF9800;"></i>
      </div>
    </div>
  </div>

  <!-- Student Card 2 -->
  <div class="student-card">
    <div class="student-header" onclick="toggleProgress(this)">
      <div class="student-email">student2@gmail.com</div>
      <i class="fas fa-chevron-down toggle-icon"></i>
    </div>

    <div class="progress-list">
      <div class="progress-item">
        <div class="percentage-circle red">45%</div>

        <div class="progress-details">
          <div class="quiz-title">Science Quiz</div>
          <div class="score-text">Score: 9 / 20</div>
        </div>

        <i class="fas fa-chart-bar chart-icon" style="color:#F44336;"></i>
      </div>

      <div class="progress-item">
        <div class="percentage-circle green">88%</div>

        <div class="progress-details">
          <div class="quiz-title">English Quiz</div>
          <div class="score-text">Score: 22 / 25</div>
        </div>

        <i class="fas fa-chart-bar chart-icon" style="color:#4CAF50;"></i>
      </div>
    </div>
  </div>
</div>

<script>
  function toggleProgress(header) {
    const content = header.nextElementSibling;
    const icon = header.querySelector('.toggle-icon');

    if (content.style.display === 'block') {
      content.style.display = 'none';
      icon.style.transform = 'rotate(0deg)';
    } else {
      content.style.display = 'block';
      icon.style.transform = 'rotate(180deg)';
    }
  }
</script>

</body>
</html>

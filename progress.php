<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Progress Dashboard</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
      overflow-x: hidden;
      position: relative;
      padding: 20px;
    }

    .circle-top {
      position: absolute;
      top: -50px;
      right: -30px;
      width: 120px;
      height: 120px;
      background: #AB47BC;
      border-radius: 50%;
    }

    .diamond-shape {
      position: absolute;
      top: 120px;
      left: -40px;
      width: 60px;
      height: 60px;
      background: #6A1B9A;
      transform: rotate(45deg);
    }

    .bottom-block {
      position: absolute;
      bottom: -60px;
      right: -30px;
      width: 90px;
      height: 90px;
      background: #7B1FA2;
      border-radius: 16px;
      transform: rotate(25deg);
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      position: relative;
      z-index: 2;
    }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }

    .page-title {
      font-size: 32px;
      font-weight: bold;
      color: #000;
    }

    .pdf-btn {
      background: #6A1B9A;
      color: white;
      border: none;
      padding: 12px 20px;
      border-radius: 12px;
      cursor: pointer;
      font-size: 15px;
      transition: 0.3s ease;
    }

    .pdf-btn:hover {
      background: #8E24AA;
    }

    .banner-image {
      width: 100%;
      max-width: 100%;
      height: 240px;
      object-fit: contain;
      border-radius: 20px;
      margin-bottom: 25px;
    }

    .section-title {
      font-size: 24px;
      font-weight: bold;
      color: #6A1B9A;
      margin-bottom: 20px;
    }

    .chart-card {
      background: white;
      border-radius: 20px;
      padding: 20px;
      margin-bottom: 30px;
      box-shadow: 0 6px 15px rgba(106, 27, 154, 0.15);
    }

    .quiz-title {
      font-size: 18px;
      font-weight: bold;
      color: #6A1B9A;
      margin-bottom: 15px;
    }

    .attempts-title {
      font-size: 22px;
      font-weight: bold;
      margin-bottom: 20px;
      color: #222;
    }

    .attempt-card {
      background: white;
      border-radius: 18px;
      padding: 18px;
      margin-bottom: 18px;
      box-shadow: 0 4px 12px rgba(106, 27, 154, 0.12);
    }

    .attempt-top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 12px;
    }

    .attempt-left {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .percent-circle {
      width: 55px;
      height: 55px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      font-weight: bold;
      color: #333;
    }

    .attempt-info h4 {
      font-size: 16px;
      margin-bottom: 5px;
    }

    .attempt-info p {
      font-size: 14px;
      color: #555;
    }

    .attempt-icon {
      font-size: 24px;
    }

    .progress-bar {
      width: 100%;
      height: 8px;
      border-radius: 10px;
      overflow: hidden;
      background: #eee;
    }

    .progress-fill {
      height: 100%;
      border-radius: 10px;
    }

    @media(max-width: 768px) {
      .top-bar {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
      }

      .attempt-top {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }
    }
  </style>
</head>
<body>

  <div class="circle-top"></div>
  <div class="diamond-shape"></div>
  <div class="bottom-block"></div>

  <div class="container">

    <div class="top-bar">
      <h1 class="page-title">Progress Dashboard</h1>
      <button class="pdf-btn" onclick="window.print()">Export PDF</button>
    </div>

    <img src="assets/images/progress.png" alt="Progress" class="banner-image">

    <h2 class="section-title">Performance Chart</h2>

    <div class="chart-card">
      <div class="quiz-title">Database Systems</div>
      <canvas id="chart1"></canvas>
    </div>

    <div class="chart-card">
      <div class="quiz-title">Web Development</div>
      <canvas id="chart2"></canvas>
    </div>

    <div class="chart-card">
      <div class="quiz-title">Programming Fundamentals</div>
      <canvas id="chart3"></canvas>
    </div>

    <h2 class="attempts-title">Quiz Attempts</h2>

    <?php
      $attempts = [
        ["file" => "Database Systems", "score" => 9, "total" => 10],
        ["file" => "Web Development", "score" => 7, "total" => 10],
        ["file" => "Programming Fundamentals", "score" => 5, "total" => 10],
        ["file" => "Operating Systems", "score" => 8, "total" => 10],
      ];

      foreach ($attempts as $attempt) {
        $percent = round(($attempt['score'] / $attempt['total']) * 100);

        if ($percent >= 85) {
          $color = '#4CAF50';
          $bg = 'rgba(76,175,80,0.15)';
        } elseif ($percent >= 60) {
          $color = '#FF9800';
          $bg = 'rgba(255,152,0,0.15)';
        } else {
          $color = '#F44336';
          $bg = 'rgba(244,67,54,0.15)';
        }
    ?>

    <div class="attempt-card">
      <div class="attempt-top">
        <div class="attempt-left">
          <div class="percent-circle" style="background: <?php echo $bg; ?>; color: <?php echo $color; ?>;">
            <?php echo $percent; ?>%
          </div>

          <div class="attempt-info">
            <h4><?php echo $attempt['file']; ?></h4>
            <p>Score: <?php echo $attempt['score']; ?> / <?php echo $attempt['total']; ?> • <?php echo $percent; ?>%</p>
          </div>
        </div>

        <div class="attempt-icon" style="color: <?php echo $color; ?>;">📊</div>
      </div>

      <div class="progress-bar">
        <div class="progress-fill" style="width: <?php echo $percent; ?>%; background: <?php echo $color; ?>;"></div>
      </div>
    </div>

    <?php } ?>

  </div>

  <script>
    function createChart(canvasId, dataValues, colors) {
      const ctx = document.getElementById(canvasId).getContext('2d');

      new Chart(ctx, {
        type: 'bar',
        data: {
          labels: ['Attempt 1', 'Attempt 2', 'Attempt 3', 'Attempt 4', 'Attempt 5'],
          datasets: [{
            data: dataValues,
            backgroundColor: colors,
            borderRadius: 8,
            barThickness: 30
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: {
              display: false
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              max: 100
            }
          }
        }
      });
    }

    createChart('chart1', [50, 60, 75, 85, 90], ['#F44336', '#FF9800', '#FF9800', '#4CAF50', '#4CAF50']);
    createChart('chart2', [40, 55, 65, 70, 80], ['#F44336', '#F44336', '#FF9800', '#FF9800', '#4CAF50']);
    createChart('chart3', [30, 45, 55, 60, 75], ['#F44336', '#F44336', '#F44336', '#FF9800', '#4CAF50']);
  </script>

</body>
</html>

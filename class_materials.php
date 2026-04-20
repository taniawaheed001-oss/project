
<?php
$className = isset($_GET['class']) ? $_GET['class'] : 'Database Systems';

$materials = [
  [
    'name' => 'Lecture 1 Notes.pdf',
    'updated' => '2026-04-18 10:30 AM'
  ],
  [
    'name' => 'Assignment Guidelines.docx',
    'updated' => '2026-04-17 04:15 PM'
  ],
  [
    'name' => 'Database ER Diagram.png',
    'updated' => '2026-04-16 01:20 PM'
  ]
];

$messages = [
  [
    'question' => 'Will quiz come from lecture 1?',
    'answer' => 'Yes, lecture 1 and lecture 2 are included.'
  ],
  [
    'question' => 'When is assignment submission date?',
    'answer' => 'Submission date is next Friday.'
  ],
  [
    'question' => 'Can we use XAMPP for project?',
    'answer' => 'Yes, you can use XAMPP or Laragon.'
  ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $className; ?> Materials</title>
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
      overflow-x: hidden;
      position: relative;
    }

    .circle-top {
      position: absolute;
      top: -40px;
      right: -30px;
      width: 120px;
      height: 120px;
      background: #AB47BC;
      border-radius: 50%;
    }

    .diamond-shape {
      position: absolute;
      top: 100px;
      left: -40px;
      width: 60px;
      height: 60px;
      background: #6A1B9A;
      transform: rotate(45deg);
    }

    .bottom-block {
      position: absolute;
      bottom: -50px;
      right: -30px;
      width: 90px;
      height: 90px;
      background: #7B1FA2;
      border-radius: 16px;
      transform: rotate(25deg);
    }

    .container {
      max-width: 1100px;
      margin: auto;
      padding: 20px;
      position: relative;
      z-index: 2;
    }

    .page-title {
      font-size: 30px;
      font-weight: bold;
      color: #000;
      margin-bottom: 25px;
    }

    .banner-image {
      width: 100%;
      height: 240px;
      object-fit: contain;
      border-radius: 20px;
      margin-bottom: 25px;
    }

    .material-card,
    .qa-card {
      background: #F8EAF6;
      border-radius: 16px;
      padding: 18px;
      margin-bottom: 15px;
      box-shadow: 0 4px 12px rgba(106, 27, 154, 0.12);
    }

    .material-card {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 15px;
    }

    .material-info h3 {
      color: #6A1B9A;
      margin-bottom: 5px;
      font-size: 18px;
    }

    .material-info p {
      color: #666;
      font-size: 14px;
    }

    .download-btn {
      background: #6A1B9A;
      color: white;
      border: none;
      padding: 10px 15px;
      border-radius: 12px;
      cursor: pointer;
      transition: 0.3s;
    }

    .download-btn:hover {
      background: #8E24AA;
    }

    .section-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin: 30px 0 15px;
      flex-wrap: wrap;
      gap: 10px;
    }

    .section-title {
      font-size: 22px;
      font-weight: bold;
      color: #222;
    }

    .switch-container {
      display: flex;
      align-items: center;
      gap: 10px;
      color: #555;
    }

    .question {
      color: #333;
      font-weight: 600;
      margin-bottom: 8px;
    }

    .answer {
      color: green;
    }

    .question-box {
      display: flex;
      gap: 10px;
      margin-top: 20px;
    }

    .question-box input {
      flex: 1;
      padding: 14px;
      border-radius: 14px;
      border: 1px solid #ccc;
      outline: none;
      font-size: 15px;
    }

    .send-btn {
      width: 55px;
      border: none;
      background: #6A1B9A;
      color: white;
      border-radius: 14px;
      cursor: pointer;
      font-size: 18px;
    }

    .send-btn:hover {
      background: #8E24AA;
    }

    @media(max-width: 768px) {
      .material-card {
        flex-direction: column;
        align-items: flex-start;
      }

      .question-box {
        flex-direction: column;
      }

      .send-btn {
        width: 100%;
        height: 50px;
      }
    }
  </style>
</head>
<body>

  <div class="circle-top"></div>
  <div class="diamond-shape"></div>
  <div class="bottom-block"></div>

  <div class="container">
    <h1 class="page-title"><?php echo $className; ?></h1>

    <img src="assets/images/materials.png" alt="Materials" class="banner-image">

    <?php foreach($materials as $material): ?>
      <div class="material-card">
        <div class="material-info">
          <h3><?php echo $material['name']; ?></h3>
          <p>Last Modified: <?php echo $material['updated']; ?></p>
        </div>

        <button class="download-btn">
          <i class="fas fa-download"></i> Download
        </button>
      </div>
    <?php endforeach; ?>

    <div class="section-header">
      <h2 class="section-title">Q&A Section</h2>

      <div class="switch-container">
        <span>My Questions</span>
        <input type="checkbox">
      </div>
    </div>

    <?php foreach($messages as $msg): ?>
      <div class="qa-card">
        <div class="question">Q: <?php echo $msg['question']; ?></div>
        <div class="answer">A: <?php echo $msg['answer']; ?></div>
      </div>
    <?php endforeach; ?>

    <div class="question-box">
      <input type="text" placeholder="Ask a question...">
      <button class="send-btn">
        <i class="fas fa-paper-plane"></i>
      </button>
    </div>
  </div>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Teacher Class Detail</title>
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
      background: linear-gradient(135deg, #E0BBE4, #F3E5F5);
      overflow-x: hidden;
      position: relative;
      padding: 20px;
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

    .square-left {
      position: absolute;
      top: 100px;
      left: -40px;
      width: 60px;
      height: 60px;
      background: #6A1B9A;
      transform: rotate(45deg);
    }

    .shape-bottom {
      position: absolute;
      bottom: -50px;
      right: -30px;
      width: 90px;
      height: 90px;
      background: #7B1FA2;
      border-radius: 16px;
      transform: rotate(20deg);
    }

    .page-container {
      max-width: 1200px;
      margin: auto;
      position: relative;
      z-index: 2;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .header h1 {
      color: #4A148C;
      font-size: 30px;
      font-weight: bold;
    }

    .upload-btn {
      background: #6A1B9A;
      color: white;
      border: none;
      padding: 14px 20px;
      border-radius: 14px;
      cursor: pointer;
      font-size: 15px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 10px;
      transition: 0.3s;
    }

    .upload-btn:hover {
      background: #4A148C;
      transform: translateY(-2px);
    }

    .content-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 25px;
    }

    .section-card {
      background: rgba(255,255,255,0.9);
      border-radius: 22px;
      padding: 20px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .section-title {
      font-size: 20px;
      font-weight: bold;
      color: #6A1B9A;
      margin-bottom: 18px;
    }

    .material-card,
    .question-card {
      background: #F8EAF6;
      border-radius: 16px;
      padding: 15px;
      margin-bottom: 14px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .material-top,
    .question-top {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .material-name,
    .question-text {
      font-size: 16px;
      font-weight: 600;
      color: #6A1B9A;
    }

    .material-actions,
    .reply-actions {
      display: flex;
      gap: 10px;
    }

    .icon-btn {
      background: transparent;
      border: none;
      cursor: pointer;
      font-size: 18px;
      transition: 0.3s;
    }

    .icon-btn.delete {
      color: #E53935;
    }

    .icon-btn.open {
      color: #43A047;
    }

    .icon-btn.send {
      color: #6A1B9A;
    }

    .icon-btn:hover {
      transform: scale(1.15);
    }

    .answer-text {
      margin-top: 10px;
      color: green;
      font-weight: 500;
    }

    .reply-box {
      display: flex;
      gap: 10px;
      margin-top: 12px;
    }

    .reply-box input {
      flex: 1;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 12px;
      outline: none;
    }

    .switch-row {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      margin-bottom: 15px;
      color: #4A148C;
      font-weight: 500;
    }

    .empty-text {
      text-align: center;
      color: #666;
      padding: 20px;
    }

    @media (max-width: 900px) {
      .content-grid {
        grid-template-columns: 1fr;
      }

      .header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
      }
    }
  </style>
</head>
<body>

<div class="circle-top"></div>
<div class="square-left"></div>
<div class="shape-bottom"></div>

<div class="page-container">

  <div class="header">
    <h1>Materials: Web Development Class</h1>

    <button class="upload-btn">
      <i class="fas fa-upload"></i>
      Upload File
    </button>
  </div>

  <div class="content-grid">

    <!-- Materials Section -->
    <div class="section-card">
      <div class="section-title">Uploaded Materials</div>

      <div class="material-card">
        <div class="material-top">
          <div class="material-name">Introduction_to_HTML.pdf</div>

          <div class="material-actions">
            <button class="icon-btn open">
              <i class="fas fa-eye"></i>
            </button>
            <button class="icon-btn delete">
              <i class="fas fa-trash"></i>
            </button>
          </div>
        </div>
      </div>

      <div class="material-card">
        <div class="material-top">
          <div class="material-name">CSS_Notes.docx</div>

          <div class="material-actions">
            <button class="icon-btn open">
              <i class="fas fa-eye"></i>
            </button>
            <button class="icon-btn delete">
              <i class="fas fa-trash"></i>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Questions Section -->
    <div class="section-card">
      <div class="switch-row">
        <label for="showAll">Show all messages</label>
        <input type="checkbox" id="showAll">
      </div>

      <div class="section-title">Student Questions</div>

      <div class="question-card">
        <div class="question-top">
          <div class="question-text">Q: What is the difference between HTML and CSS?</div>
        </div>

        <div class="reply-box">
          <input type="text" placeholder="Write your reply...">
          <button class="icon-btn send">
            <i class="fas fa-paper-plane"></i>
          </button>
        </div>
      </div>

      <div class="question-card">
        <div class="question-top">
          <div class="question-text">Q: Can you explain JavaScript events?</div>
        </div>

        <div class="answer-text">
          A: JavaScript events are actions that happen in the browser like click, hover, submit etc.
        </div>
      </div>

      <div class="question-card">
        <div class="question-top">
          <div class="question-text">Q: How do I link CSS file to HTML?</div>
        </div>

        <div class="reply-box">
          <input type="text" placeholder="Write your reply...">
          <button class="icon-btn send">
            <i class="fas fa-paper-plane"></i>
          </button>
        </div>
      </div>
    </div>

  </div>
</div>

</body>
</html>

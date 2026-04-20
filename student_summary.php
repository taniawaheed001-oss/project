<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AI Summarizer</title>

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
      padding: 20px;
    }

    .container {
      max-width: 1100px;
      margin: auto;
    }

    .page-title {
      text-align: center;
      font-size: 32px;
      font-weight: bold;
      color: #2D1B4E;
      margin-bottom: 30px;
    }

    .summary-card {
      background: #fff;
      border-radius: 25px;
      padding: 35px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
      text-align: center;
      margin-bottom: 40px;
    }

    .summary-icon {
      font-size: 80px;
      color: #9C27B0;
      margin-bottom: 20px;
    }

    .status-text {
      font-size: 17px;
      color: #444;
      margin-bottom: 30px;
      font-weight: 500;
    }

    .progress-container {
      width: 100%;
      background: #eee;
      border-radius: 30px;
      overflow: hidden;
      height: 16px;
      margin-bottom: 15px;
      display: none;
    }

    .progress-bar {
      height: 100%;
      width: 0%;
      background: linear-gradient(90deg, #BA68C8, #8E24AA);
      transition: width 0.3s ease;
    }

    .progress-text {
      display: none;
      font-weight: bold;
      color: #6A1B9A;
      margin-bottom: 20px;
    }

    .upload-btn {
      background: #9C27B0;
      color: white;
      border: none;
      padding: 15px 40px;
      border-radius: 15px;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
      display: inline-flex;
      align-items: center;
      gap: 10px;
    }

    .upload-btn:hover {
      background: #7B1FA2;
      transform: translateY(-2px);
    }

    .recent-title {
      font-size: 22px;
      font-weight: bold;
      color: #2D1B4E;
      margin-bottom: 20px;
    }

    .summary-list {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .summary-item {
      background: white;
      border-radius: 18px;
      padding: 18px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      transition: 0.3s;
    }

    .summary-item:hover {
      transform: translateY(-2px);
    }

    .summary-left {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .summary-left i {
      font-size: 28px;
      color: #9C27B0;
    }

    .summary-info h4 {
      font-size: 16px;
      color: #333;
      margin-bottom: 5px;
    }

    .summary-info p {
      font-size: 13px;
      color: #777;
    }

    .download-btn {
      background: #4CAF50;
      color: white;
      border: none;
      width: 45px;
      height: 45px;
      border-radius: 50%;
      cursor: pointer;
      transition: 0.3s;
    }

    .download-btn:hover {
      background: #388E3C;
      transform: scale(1.1);
    }

    .success-icon {
      color: #4CAF50;
      font-size: 80px;
      display: none;
      margin-bottom: 20px;
      animation: pop 0.5s ease;
    }

    @keyframes pop {
      0% {
        transform: scale(0.4);
        opacity: 0;
      }
      100% {
        transform: scale(1);
        opacity: 1;
      }
    }

    input[type="file"] {
      display: none;
    }

    @media (max-width: 768px) {
      .summary-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
      }

      .download-btn {
        align-self: flex-end;
      }
    }
  </style>
</head>
<body>

<div class="container">

  <div class="page-title">AI Summarizer</div>

  <div class="summary-card">
    <div id="defaultIcon" class="summary-icon">
      <i class="fas fa-file-pdf"></i>
    </div>

    <div id="successIcon" class="success-icon">
      <i class="fas fa-check-circle"></i>
    </div>

    <div class="status-text" id="statusText">
      Select a PDF to begin
    </div>

    <div class="progress-container" id="progressContainer">
      <div class="progress-bar" id="progressBar"></div>
    </div>

    <div class="progress-text" id="progressText">0%</div>

    <label for="pdfUpload" class="upload-btn">
      <i class="fas fa-cloud-upload-alt"></i>
      Select PDF
    </label>

    <input type="file" id="pdfUpload" accept=".pdf">
  </div>

  <div class="recent-title">Recent Summaries</div>

  <div class="summary-list">
    <div class="summary-item">
      <div class="summary-left">
        <i class="fas fa-file-alt"></i>
        <div class="summary-info">
          <h4>Operating Systems Notes</h4>
          <p>Created: 2026-04-18</p>
        </div>
      </div>

      <button class="download-btn">
        <i class="fas fa-download"></i>
      </button>
    </div>

    <div class="summary-item">
      <div class="summary-left">
        <i class="fas fa-file-alt"></i>
        <div class="summary-info">
          <h4>Database Management Summary</h4>
          <p>Created: 2026-04-16</p>
        </div>
      </div>

      <button class="download-btn">
        <i class="fas fa-download"></i>
      </button>
    </div>

    <div class="summary-item">
      <div class="summary-left">
        <i class="fas fa-file-alt"></i>
        <div class="summary-info">
          <h4>Artificial Intelligence Concepts</h4>
          <p>Created: 2026-04-12</p>
        </div>
      </div>

      <button class="download-btn">
        <i class="fas fa-download"></i>
      </button>
    </div>
  </div>

</div>

<script>
  const uploadInput = document.getElementById('pdfUpload');
  const progressContainer = document.getElementById('progressContainer');
  const progressBar = document.getElementById('progressBar');
  const progressText = document.getElementById('progressText');
  const statusText = document.getElementById('statusText');
  const defaultIcon = document.getElementById('defaultIcon');
  const successIcon = document.getElementById('successIcon');

  uploadInput.addEventListener('change', function() {
    if (this.files.length > 0) {
      defaultIcon.style.display = 'none';
      successIcon.style.display = 'none';
      progressContainer.style.display = 'block';
      progressText.style.display = 'block';

      let progress = 0;
      statusText.innerText = 'Uploading to server...';

      const interval = setInterval(() => {
        progress += 10;
        progressBar.style.width = progress + '%';
        progressText.innerText = progress + '%';

        if (progress < 100) {
          statusText.innerText = 'Generating summary...';
        }

        if (progress >= 100) {
          clearInterval(interval);
          progressContainer.style.display = 'none';
          progressText.style.display = 'none';
          successIcon.style.display = 'block';
          statusText.innerText = 'Summary Generated Successfully!';
        }
      }, 300);
    }
  });
</script>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Teacher Summary</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #E0BBE4, #F3E5F5);
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    .container {
      width: 100%;
      max-width: 500px;
      background: rgba(255,255,255,0.95);
      border-radius: 24px;
      padding: 40px 30px;
      box-shadow: 0 15px 40px rgba(0,0,0,0.1);
      text-align: center;
    }

    .upload-icon {
      width: 90px;
      height: 90px;
      background: #F3E5F5;
      border-radius: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0 auto 20px;
      font-size: 42px;
      color: #BA68C8;
    }

    h1 {
      font-size: 28px;
      color: #333;
      margin-bottom: 10px;
    }

    p {
      color: #777;
      font-size: 14px;
      margin-bottom: 30px;
    }

    .file-box {
      border: 2px dashed #D1C4E9;
      border-radius: 18px;
      padding: 30px 20px;
      background: #FAF7FC;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-bottom: 20px;
    }

    .file-box:hover {
      border-color: #BA68C8;
      background: #F5ECF8;
    }

    .file-box input {
      display: none;
    }

    .file-name {
      margin-top: 12px;
      color: #555;
      font-size: 14px;
      word-break: break-word;
    }

    .btn {
      width: 100%;
      padding: 14px;
      border: none;
      border-radius: 14px;
      background: #BA68C8;
      color: white;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s ease;
    }

    .btn:hover {
      background: #A855B7;
    }

    .btn:disabled {
      background: #D1A8DD;
      cursor: not-allowed;
    }

    .progress-container {
      margin-top: 25px;
      display: none;
    }

    .progress-bar {
      width: 100%;
      height: 12px;
      background: #eee;
      border-radius: 20px;
      overflow: hidden;
      margin-top: 10px;
    }

    .progress-fill {
      width: 0%;
      height: 100%;
      background: linear-gradient(90deg, #BA68C8, #D1A8DD);
      border-radius: 20px;
      transition: width 0.3s ease;
    }

    .status-text {
      margin-top: 12px;
      font-size: 15px;
      color: #555;
      font-weight: 500;
    }

    .checkmark {
      display: none;
      font-size: 50px;
      color: #4CAF50;
      margin-top: 20px;
      animation: pop 0.5s ease;
    }

    @keyframes pop {
      0% {
        transform: scale(0.5);
        opacity: 0;
      }
      100% {
        transform: scale(1);
        opacity: 1;
      }
    }

    @media (max-width: 600px) {
      .container {
        padding: 30px 20px;
      }

      h1 {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="upload-icon">📄</div>

    <h1>Teacher Summary</h1>
    <p>Upload a PDF file to generate a summarized document.</p>

    <label class="file-box">
      <input type="file" id="pdfFile" accept=".pdf">
      <div>Click here to upload PDF</div>
      <div class="file-name" id="fileName">No file selected</div>
    </label>

    <button class="btn" id="uploadBtn">Upload PDF</button>

    <div class="progress-container" id="progressContainer">
      <div class="progress-bar">
        <div class="progress-fill" id="progressFill"></div>
      </div>
      <div class="status-text" id="statusText">Connecting to server...</div>
      <div class="checkmark" id="checkmark">✔</div>
    </div>
  </div>

  <script>
    const pdfFile = document.getElementById('pdfFile');
    const fileName = document.getElementById('fileName');
    const uploadBtn = document.getElementById('uploadBtn');
    const progressContainer = document.getElementById('progressContainer');
    const progressFill = document.getElementById('progressFill');
    const statusText = document.getElementById('statusText');
    const checkmark = document.getElementById('checkmark');

    pdfFile.addEventListener('change', function() {
      if (pdfFile.files.length > 0) {
        fileName.textContent = pdfFile.files[0].name;
      } else {
        fileName.textContent = 'No file selected';
      }
    });

    uploadBtn.addEventListener('click', function() {
      if (pdfFile.files.length === 0) {
        alert('Please select a PDF file first');
        return;
      }

      progressContainer.style.display = 'block';
      progressFill.style.width = '0%';
      statusText.textContent = 'Connecting to server...';
      checkmark.style.display = 'none';
      uploadBtn.disabled = true;

      let progress = 0;

      const interval = setInterval(() => {
        progress += 10;
        progressFill.style.width = progress + '%';

        if (progress < 100) {
          statusText.textContent = 'Summarizing: ' + progress + '%';
        } else {
          clearInterval(interval);
          statusText.textContent = 'Success!';
          checkmark.style.display = 'block';
          uploadBtn.disabled = false;
        }
      }, 400);
    });
  </script>

</body>
</html>

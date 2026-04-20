<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Virtual Classes</title>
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
      overflow-x: hidden;
      position: relative;
      padding: 30px 20px;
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

    .box-bottom {
      position: absolute;
      bottom: -50px;
      right: -30px;
      width: 90px;
      height: 90px;
      background: #7B1FA2;
      border-radius: 16px;
      transform: rotate(20deg);
    }

    .container {
      max-width: 900px;
      margin: auto;
      position: relative;
      z-index: 2;
    }

    .page-title {
      text-align: center;
      font-size: 32px;
      font-weight: 700;
      color: #4A148C;
      margin-bottom: 25px;
    }

    .hero-image {
      width: 100%;
      max-height: 260px;
      object-fit: contain;
      border-radius: 20px;
      margin-bottom: 25px;
      background: rgba(255,255,255,0.5);
      padding: 15px;
    }

    .form-card {
      background: rgba(255,255,255,0.95);
      border-radius: 24px;
      padding: 30px;
      box-shadow: 0 15px 35px rgba(0,0,0,0.08);
      margin-bottom: 35px;
    }

    .form-group {
      margin-bottom: 18px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      color: #6A1B9A;
      font-weight: 600;
    }

    .form-group input {
      width: 100%;
      padding: 14px 16px;
      border: 1px solid #D1C4E9;
      border-radius: 12px;
      outline: none;
      font-size: 15px;
    }

    .form-group input:focus {
      border-color: #BA68C8;
      box-shadow: 0 0 0 4px rgba(186,104,200,0.15);
    }

    .create-btn {
      width: 100%;
      background: #BA68C8;
      color: white;
      border: none;
      padding: 14px;
      border-radius: 14px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s ease;
    }

    .create-btn:hover {
      background: #A855B7;
    }

    .section-title {
      font-size: 22px;
      font-weight: 700;
      color: #6A1B9A;
      margin-bottom: 20px;
    }

    .class-list {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .class-card {
      background: #F8EAF6;
      border-radius: 18px;
      padding: 18px 20px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.08);
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 15px;
    }

    .class-info h3 {
      color: #6A1B9A;
      font-size: 18px;
      margin-bottom: 6px;
    }

    .class-info p {
      color: #555;
      font-size: 14px;
    }

    .class-actions {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .join-code {
      background: white;
      padding: 8px 12px;
      border-radius: 10px;
      font-size: 13px;
      color: #6A1B9A;
      font-weight: 600;
    }

    .delete-btn {
      background: #ffebee;
      color: red;
      border: none;
      padding: 10px 14px;
      border-radius: 10px;
      cursor: pointer;
      font-size: 14px;
      font-weight: 600;
    }

    .delete-btn:hover {
      background: #ffcdd2;
    }

    @media (max-width: 768px) {
      .class-card {
        flex-direction: column;
        align-items: flex-start;
      }

      .class-actions {
        width: 100%;
        justify-content: space-between;
      }
    }
  </style>
</head>
<body>

  <div class="circle-top"></div>
  <div class="square-left"></div>
  <div class="box-bottom"></div>

  <div class="container">
    <div class="page-title">Virtual Classes</div>

    <img src="assets/images/class.png" alt="Class Image" class="hero-image">

    <div class="form-card">
      <div class="form-group">
        <label>Class Name</label>
        <input type="text" id="className" placeholder="Enter class name">
      </div>

      <div class="form-group">
        <label>Course</label>
        <input type="text" id="courseName" placeholder="Enter course name">
      </div>

      <button class="create-btn" onclick="createClass()">Create Class</button>
    </div>

    <div class="section-title">All Created Classes:</div>

    <div class="class-list" id="classList">
      <div class="class-card">
        <div class="class-info">
          <h3>Web Development</h3>
          <p>Course: HTML, CSS, JavaScript</p>
        </div>
        <div class="class-actions">
          <div class="join-code">Code: ABC123</div>
          <button class="delete-btn" onclick="deleteClass(this)">Delete</button>
         <button onclick="window.location.href='teacher_class_detail.php'" class="join-code" >
                View Details
            </button>
        </div>

       
      </div>
      
    </div>
  </div>

  <script>
    function generateCode() {
      const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
      let code = '';
      for (let i = 0; i < 6; i++) {
        code += chars.charAt(Math.floor(Math.random() * chars.length));
      }
      return code;
    }

    function createClass() {
      const className = document.getElementById('className').value.trim();
      const courseName = document.getElementById('courseName').value.trim();

      if (className === '' || courseName === '') {
        alert('Please fill all fields');
        return;
      }

      const joinCode = generateCode();

      const classCard = document.createElement('div');
      classCard.className = 'class-card';

      classCard.innerHTML = `
        <div class="class-info">
          <h3>${className}</h3>
          <p>Course: ${courseName}</p>
        </div>
        <div class="class-actions">
          <div class="join-code">Code: ${joinCode}</div>
          <button class="delete-btn" onclick="deleteClass(this)">Delete</button>
        </div>
      `;

      document.getElementById('classList').prepend(classCard);

      document.getElementById('className').value = '';
      document.getElementById('courseName').value = '';

      alert('Class created successfully!');
    }

    function deleteClass(button) {
      const confirmDelete = confirm('Are you sure you want to delete this class?');
      if (confirmDelete) {
        button.closest('.class-card').remove();
        alert('Class deleted');
      }
    }
  </script>

</body>
</html>
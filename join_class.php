<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Class</title>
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
      position: relative;
      z-index: 2;
    }

    .page-title {
      font-size: 32px;
      font-weight: bold;
      color: #000;
      margin-bottom: 25px;
    }

    .banner-image {
      width: 100%;
      height: 240px;
      object-fit: contain;
      border-radius: 20px;
      margin-bottom: 30px;
    }

    .section-title {
      font-size: 22px;
      font-weight: bold;
      margin: 30px 0 15px;
      color: #222;
    }

    .class-card {
      background: #F8EAF6;
      border-radius: 16px;
      padding: 18px 20px;
      margin-bottom: 14px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 12px rgba(106, 27, 154, 0.12);
      transition: 0.3s ease;
    }

    .class-card:hover {
      transform: translateY(-3px);
    }

    .class-info h3 {
      color: #6A1B9A;
      font-size: 18px;
      margin-bottom: 6px;
    }

    .class-info p {
      color: #666;
      font-size: 14px;
    }

    .class-actions {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .join-btn,
    .materials-btn,
    .exit-btn {
      border: none;
      border-radius: 12px;
      padding: 10px 16px;
      font-size: 14px;
      cursor: pointer;
      transition: 0.3s ease;
      font-weight: 600;
    }

    .join-btn {
      background: #4CAF50;
      color: white;
    }

    .join-btn:hover {
      background: #43A047;
    }

    .materials-btn {
      background: #6A1B9A;
      color: white;
    }

    .materials-btn:hover {
      background: #8E24AA;
    }

    .exit-btn {
      background: #F44336;
      color: white;
    }

    .exit-btn:hover {
      background: #D32F2F;
    }

    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.5);
      justify-content: center;
      align-items: center;
      z-index: 999;
    }

    .modal-content {
      background: white;
      padding: 30px;
      border-radius: 20px;
      width: 90%;
      max-width: 400px;
      text-align: center;
    }

    .modal-content h2 {
      color: #6A1B9A;
      margin-bottom: 20px;
    }

    .modal-content input {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 10px;
      margin-bottom: 20px;
      font-size: 15px;
    }

    .modal-buttons {
      display: flex;
      justify-content: center;
      gap: 12px;
    }

    .cancel-btn,
    .confirm-btn {
      border: none;
      padding: 10px 18px;
      border-radius: 10px;
      cursor: pointer;
      font-weight: bold;
    }

    .cancel-btn {
      background: #ccc;
    }

    .confirm-btn {
      background: #6A1B9A;
      color: white;
    }

    @media(max-width: 768px) {
      .class-card {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
      }

      .class-actions {
        width: 100%;
        flex-wrap: wrap;
      }
    }
  </style>
</head>
<body>

  <div class="circle-top"></div>
  <div class="diamond-shape"></div>
  <div class="bottom-block"></div>

  <div class="container">
    <h1 class="page-title">Online Class</h1>

    <img src="assets/images/class.png" alt="Class" class="banner-image">

    <h2 class="section-title">Joined Classes</h2>

    <div class="class-card">
      <div class="class-info">
        <h3>Database Systems</h3>
        <p>Code: DB2024</p>
      </div>
      <div class="class-actions">
        <button class="exit-btn">Exit Class</button>
        <button class="materials-btn" onclick="window.location.href='class_materials.php?class=Database%20Systems'">
          View Materials
        </button>
      </div>
    </div>

    <div class="class-card">
      <div class="class-info">
        <h3>Web Development</h3>
        <p>Code: WEB101</p>
      </div>
      <div class="class-actions">
        <button class="exit-btn">Exit Class</button>
        <button class="materials-btn" onclick="window.location.href='class_materials.php?class=Web%20Development'">
          View Materials
        </button>
      </div>
    </div>

    <h2 class="section-title">Available Classes</h2>

    <div class="class-card">
      <div class="class-info">
        <h3>Operating Systems</h3>
        <p>Code: OS303</p>
      </div>
      <div class="class-actions">
        <button class="join-btn" onclick="openJoinModal('OS303')">Join</button>
      </div>
    </div>

    <div class="class-card">
      <div class="class-info">
        <h3>Programming Fundamentals</h3>
        <p>Code: PF100</p>
      </div>
      <div class="class-actions">
        <button class="join-btn" onclick="openJoinModal('PF100')">Join</button>
      </div>
    </div>
  </div>

  <div class="modal" id="joinModal">
    <div class="modal-content">
      <h2>Enter Join Code</h2>
      <input type="text" id="joinCode" placeholder="Class Code">
      <div class="modal-buttons">
        <button class="cancel-btn" onclick="closeJoinModal()">Cancel</button>
        <button class="confirm-btn" onclick="joinClass()">Join</button>
      </div>
    </div>
  </div>

  <script>
    const joinModal = document.getElementById('joinModal');
    const joinCodeInput = document.getElementById('joinCode');

    function openJoinModal(code) {
      joinCodeInput.value = code;
      joinModal.style.display = 'flex';
    }

    function closeJoinModal() {
      joinModal.style.display = 'none';
    }

    function joinClass() {
      alert('Successfully joined class: ' + joinCodeInput.value);
      closeJoinModal();
    }

    window.onclick = function(event) {
      if (event.target === joinModal) {
        closeJoinModal();
      }
    }
  </script>

</body>
</html>

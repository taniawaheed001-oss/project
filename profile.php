
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile </title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: #F3E5F5;
      min-height: 100vh;
    }

    .top-bar {
      background: #BA68C8;
      color: white;
      padding: 18px 24px;
      font-size: 24px;
      font-weight: 600;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .container {
      max-width: 700px;
      margin: 40px auto;
      background: white;
      border-radius: 20px;
      padding: 35px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }

    .profile-section {
      text-align: center;
      margin-bottom: 30px;
    }

    .avatar-wrapper {
      position: relative;
      width: 110px;
      margin: auto;
    }

    .avatar {
      width: 110px;
      height: 110px;
      border-radius: 50%;
      overflow: hidden;
      background: rgba(186, 104, 200, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      border: 4px solid #BA68C8;
    }

    .avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .avatar span {
      font-size: 48px;
      color: #BA68C8;
    }

    .camera-btn {
      position: absolute;
      bottom: 0;
      right: 0;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: white;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
      cursor: pointer;
      font-size: 16px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
      color: #444;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 14px 16px;
      border-radius: 12px;
      border: 1px solid #ddd;
      font-size: 15px;
      outline: none;
      transition: 0.3s ease;
    }

    input:focus {
      border-color: #BA68C8;
      box-shadow: 0 0 0 4px rgba(186,104,200,0.1);
    }

    .readonly-box {
      background: #fafafa;
      border: 1px solid #ddd;
      border-radius: 12px;
      padding: 14px 16px;
      color: #555;
    }

    .gender-options {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      margin-top: 10px;
    }

    .gender-option {
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
    }

    .gender-option input {
      accent-color: #BA68C8;
      width: 18px;
      height: 18px;
    }

    .btn {
      width: 100%;
      padding: 14px;
      border: none;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s ease;
    }

    .btn-primary {
      background: #BA68C8;
      color: white;
    }

    .btn-primary:hover {
      background: #a855b7;
    }

    .text-btn {
      background: none;
      border: none;
      color: orange;
      font-size: 15px;
      cursor: pointer;
      margin-top: 15px;
    }

    .delete-btn {
      margin-top: 30px;
      background: none;
      border: none;
      color: red;
      font-size: 16px;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 8px;
      justify-content: center;
      width: 100%;
    }

    .hidden {
      display: none;
    }

    @media (max-width: 768px) {
      .container {
        margin: 20px;
        padding: 25px;
      }
    }
  </style>
</head>
<body>

  <div class="top-bar">Profile</div>

  <div class="container">
    <div class="profile-section">
      <div class="avatar-wrapper">
        <div class="avatar" id="avatarPreview">
          <img src="assets/images/profile.png" id="profileImage" alt="Profile Photo">
        </div>
        <label for="profileUpload" class="camera-btn">📷</label>
        <input type="file" id="profileUpload" class="hidden" accept="image/*">
      </div>
    </div>

    <div class="form-group">
      <label>Display Name</label>
      <input type="text" id="displayName" placeholder="Enter your name">
    </div>

    <div class="form-group">
      <label>Email</label>
      <div class="readonly-box">student@example.com</div>
    </div>

    <div class="form-group">
      <label>Select Gender</label>
      <div class="gender-options">
        <label class="gender-option">
          <input type="radio" name="gender" value="male" checked>
          Male
        </label>

        <label class="gender-option">
          <input type="radio" name="gender" value="female">
          Female
        </label>

        <label class="gender-option">
          <input type="radio" name="gender" value="others">
          Others
        </label>
      </div>
    </div>

    <button class="btn btn-primary" onclick="updateProfile()">Update Profile</button>

    <div style="text-align:center;">
      <button class="text-btn" onclick="changePassword()">Change Password</button>
    </div>

    <button class="delete-btn" onclick="deleteAccount()">
      🗑 Delete My Account
    </button>
  </div>

  <script>
    const uploadInput = document.getElementById('profileUpload');
    const profileImage = document.getElementById('profileImage');

    uploadInput.addEventListener('change', function(event) {
      const file = event.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          profileImage.src = e.target.result;
        };
        reader.readAsDataURL(file);
      }
    });

    function updateProfile() {
      alert('Profile updated successfully');
    }

    function changePassword() {
      const newPassword = prompt('Enter your new password');

      if (newPassword && newPassword.length >= 6) {
        alert('Password changed successfully');
      } else if (newPassword !== null) {
        alert('Password must be at least 6 characters long');
      }
    }

    function deleteAccount() {
      const confirmDelete = confirm('Are you sure you want to delete your account? This action cannot be undone.');

      if (confirmDelete) {
        alert('Account deleted successfully');
        window.location.href = '../login.php';
      }
    }
  </script>

</body>
</html>


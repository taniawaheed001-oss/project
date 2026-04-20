
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Short Notes</title>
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
      background: linear-gradient(to bottom right, #E0BBE4, #F3E5F5);
      overflow-x: hidden;
      position: relative;
    }

    .top-circle {
      position: absolute;
      top: -50px;
      right: -30px;
      width: 120px;
      height: 120px;
      background: #AB47BC;
      border-radius: 50%;
      z-index: 0;
    }

    .diamond {
      position: absolute;
      top: 110px;
      left: -40px;
      width: 60px;
      height: 60px;
      background: #6A1B9A;
      transform: rotate(45deg);
      z-index: 0;
    }

    .bottom-block {
      position: absolute;
      bottom: -50px;
      right: -30px;
      width: 90px;
      height: 90px;
      background: #7B1FA2;
      border-radius: 16px;
      transform: rotate(28deg);
      z-index: 0;
    }

    .page-wrapper {
      position: relative;
      z-index: 1;
      padding: 20px;
    }

    .top-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 25px;
    }

    .top-bar h1 {
      font-size: 28px;
      color: #222;
      font-weight: 700;
    }

    .notes-banner {
      width: 100%;
      height: 240px;
      border-radius: 20px;
      overflow: hidden;
      margin-bottom: 25px;
      background: rgba(255,255,255,0.4);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .notes-banner img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }

    .notes-list {
      display: flex;
      flex-direction: column;
      gap: 18px;
    }

    .note-card {
      background: #F8EAF6;
      border-radius: 16px;
      padding: 18px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: 0 6px 16px rgba(0,0,0,0.08);
      transition: 0.3s ease;
    }

    .note-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 22px rgba(0,0,0,0.12);
    }

    .note-left {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .note-left i {
      font-size: 28px;
      color: #6A1B9A;
    }

    .note-title {
      font-size: 17px;
      font-weight: 600;
      color: #7B1FA2;
      word-break: break-word;
    }

    .note-actions {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .action-btn {
      width: 42px;
      height: 42px;
      border: none;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: 0.3s ease;
      font-size: 18px;
    }

    .download-btn {
      background: #E8F5E9;
      color: #2E7D32;
    }

    .delete-btn {
      background: #FFEBEE;
      color: #D32F2F;
    }

    .action-btn:hover {
      transform: scale(1.08);
    }

    .empty-state {
      text-align: center;
      font-size: 20px;
      color: #6A1B9A;
      margin-top: 100px;
      font-weight: 600;
    }

    @media (max-width: 768px) {
      .note-card {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
      }

      .note-actions {
        width: 100%;
        justify-content: flex-end;
      }

      .top-bar h1 {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>

  <div class="top-circle"></div>
  <div class="diamond"></div>
  <div class="bottom-block"></div>

  <div class="page-wrapper">

    <div class="top-bar">
      <h1>Short Notes</h1>
    </div>

    <div class="notes-banner">
      <img src="assets/images/notes.png" alt="Notes Banner">
    </div>

    <div class="notes-list" id="notesList">
      <!-- Notes will come here -->
    </div>

  </div>

  <script>
    const summaries = [
      {
        filename: 'Database Systems Notes.pdf',
        fileUrl: 'assets/files/database_notes.pdf'
      },
      {
        filename: 'Operating System Summary.pdf',
        fileUrl: 'assets/files/os_notes.pdf'
      },
      {
        filename: 'Web Development Notes.pdf',
        fileUrl: 'assets/files/web_notes.pdf'
      },
      {
        filename: 'Software Engineering Notes.pdf',
        fileUrl: 'assets/files/software_notes.pdf'
      }
    ];

    const notesList = document.getElementById('notesList');

    if (summaries.length === 0) {
      notesList.innerHTML = '<div class="empty-state">No Short Notes found.</div>';
    } else {
      summaries.forEach((summary, index) => {
        const card = document.createElement('div');
        card.className = 'note-card';

        card.innerHTML = `
          <div class="note-left">
            <i class="fa-solid fa-file-pdf"></i>
            <div class="note-title">${summary.filename}</div>
          </div>

          <div class="note-actions">
            <button class="action-btn download-btn" onclick="downloadFile('${summary.fileUrl}')">
              <i class="fa-solid fa-download"></i>
            </button>

            <button class="action-btn delete-btn" onclick="deleteNote(${index})">
              <i class="fa-solid fa-trash"></i>
            </button>
          </div>
        `;

        notesList.appendChild(card);
      });
    }

    function downloadFile(url) {
      window.open(url, '_blank');
    }

    function deleteNote(index) {
      const confirmDelete = confirm('Are you sure you want to delete this file?');

      if (confirmDelete) {
        summaries.splice(index, 1);
        location.reload();
      }
    }
  </script>

</body>
</html>

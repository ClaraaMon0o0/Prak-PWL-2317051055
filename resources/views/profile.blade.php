<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: #FFD700;
      font-family: 'Inter', sans-serif;
      text-align: center;
      padding: 20px;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .profile-container {
      max-width: 450px;
      width: 100%;
      margin: 20px auto;
      background: #FFFDF0;
      border: 3px solid #FFD700;
      border-radius: 24px;
      padding: 40px 30px;
      box-shadow: 0 10px 30px rgba(255, 215, 0, 0.3);
    }

    .avatar-container {
      width: 150px;
      height: 150px;
      margin: 0 auto 25px auto;
      position: relative;
    }

    .avatar {
      width: 100%;
      height: 100%;
      border-radius: 50%;
      border: 3px solid #FFD700;
      background: #FFD700 url('https://cdn-icons-png.flaticon.com/512/847/847969.png') no-repeat center;
      background-size: 70%;
      box-shadow: 0 5px 15px rgba(255, 215, 0, 0.4);
    }

    .avatar-overlay {
      position: absolute;
      bottom: 5px;
      right: 5px;
      width: 45px;
      height: 45px;
      background: #FFD700;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 2px solid white;
      color: white;
      font-size: 22px;
      box-shadow: 0 0 10px #FFD700;
    }

    .title {
      font-family: 'Playfair Display', serif;
      color: #B8860B;
      font-size: 32px;
      margin-bottom: 25px;
      font-weight: 600;
    }

    .info-box {
      background: rgba(255, 215, 0, 0.1);
      color: #5a3e36;
      padding: 16px 20px;
      border-radius: 16px;
      margin: 15px 0;
      border: 2px solid #FFD700;
      font-size: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      box-shadow: 0 4px 10px rgba(255, 215, 0, 0.15);
    }

    .paw-icon {
      color: #FFD700;
      font-size: 20px;
      text-shadow: 0 0 8px #FFD700;
    }

    .divider {
      width: 60px;
      height: 3px;
      background: #FFD700;
      margin: 25px auto;
      border-radius: 3px;
    }

    .quote {
      font-style: italic;
      color: #B8860B;
      margin: 20px 0;
      font-size: 17px;
      padding: 12px;
      background: rgba(255, 215, 0, 0.1);
      border-radius: 12px;
      border-left: 3px solid #FFD700;
    }

    .social-icons {
      display: flex;
      justify-content: center;
      gap: 18px;
      margin-top: 25px;
    }

    .social-icon {
      width: 45px;
      height: 45px;
      border-radius: 50%;
      background: rgba(255, 215, 0, 0.2);
      color: #B8860B;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      border: 1px solid #FFD700;
    }

    .footer {
      margin-top: 25px;
      font-size: 15px;
      color: #B8860B;
      padding: 10px;
      border-top: 1px dashed #FFD700;
    }

    @media (max-width: 480px) {
      .profile-container {
        padding: 30px 20px;
        max-width: 90%;
      }
      
      .avatar-container {
        width: 140px;
        height: 140px;
      }
      
      .title {
        font-size: 28px;
      }
    }
  </style>
</head>
<body>
  <div class="profile-container">
    <div class="avatar-container">
      <div class="avatar"></div>
      <div class="avatar-overlay">
        <i class="fas fa-paw"></i>
      </div>
    </div>

    <h1 class="title">Clara's Profile</h1>

    <div class="info-box">
      <i class="fas fa-paw paw-icon"></i>
      <span>Clara</span>
    </div>
    <div class="info-box">
      <i class="fas fa-paw paw-icon"></i>
      <span>d</span>
    </div>
    <div class="info-box">
      <i class="fas fa-paw paw-icon"></i>
      <span>2317051055</span>
    </div>

    <div class="divider"></div>

    <p class="quote">"Life Motto: Just meow :3"</p>

    <div class="footer">
    </div>
  </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Select Language - Rentro</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #fff;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .language-box {
      max-width: 800px;
      width: 90%;
      text-align: center;
    }

    h2 {
      font-size: 28px;
      margin-bottom: 30px;
    }

    .languages {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      justify-items: center;
    }

    .languages button {
      padding: 12px 30px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      background: #f4f4f4;
      transition: 0.3s;
    }

    .languages button:hover {
      background: #ddd;
    }

    .languages .active {
      background: #000;
      color: #fff;
    }

    .close-btn {
      position: absolute;
      top: 20px;
      right: 30px;
      font-size: 28px;
      font-weight: bold;
      cursor: pointer;
    }
  </style>
</head>
<body>

  <div class="close-btn">&times;</div>

  <div class="language-box">
    <h2>Select your preferred language</h2>

    <div class="languages">
      <button>বাংলা</button>
      <button class="active">English</button>
      <button>हिन्दी</button>
      <button>ಕನ್ನಡ</button>
      <button>मराठी</button>
      <button>தமிழ்</button>
      <button>తెలుగు</button>
      <button>اردو</button>
    </div>
  </div>

</body>
</html>

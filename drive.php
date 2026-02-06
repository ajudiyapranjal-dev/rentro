<?php 
session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Drive With Us - Rentro</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      background: #f8f9fb;
      color: #333;
      overflow-x: hidden;
    }

    /* Hero / Why Drive */
    .why-drive {
      text-align: center;
      padding: 60px 20px;
      background: linear-gradient(135deg, #ffae00ff, #ffe600ff);
      color: white;
      animation: fadeIn 2s ease;
    }

    .why-drive h2 {
      font-size: 2.5rem;
      margin-bottom: 20px;
      animation: slideDown 1.2s ease;
    }

    .why-drive img {
      max-width: 220px;
      margin: 20px 0;
      animation: zoomIn 1.5s ease;
    }

    .benefits {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 30px;
      margin-top: 30px;
    }

    .benefit {
      background: white;
      color: #333;
      flex: 1 1 250px;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 8px 18px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      animation: fadeUp 1.2s ease;
    }

    .benefit:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }

    .benefit i {
      font-size: 2rem;
      margin-bottom: 15px;
      color: #ffbb00ff;
    }

    .benefit h3 {
      margin-bottom: 10px;
      font-size: 1.3rem;
    }

    /* Signup Section */
    .signup-section {
      padding: 60px 20px;
      max-width: 1100px;
      margin: auto;
    }

    .signup-section h2 {
      text-align: center;
      font-size: 2rem;
      margin-bottom: 40px;
      position: relative;
    }

    .signup-section h2::after {
      content: "";
      width: 70px;
      height: 4px;
      background: #ffaa00ff;
      display: block;
      margin: 10px auto 0;
      border-radius: 2px;
    }

    .tabs {
      display: flex;
      justify-content: center;
      margin-bottom: 30px;
    }

    .tab {
      padding: 12px 25px;
      background: #f1f1f1;
      margin: 0 10px;
      cursor: pointer;
      border-radius: 30px;
      font-weight: 500;
      transition: 0.3s;
    }

    .tab.active {
      background: #ffb700ff;
      color: white;
      transform: scale(1.05);
    }

    .tab:hover {
      background: #b3a700ff;
      color: white;
    }

    .tab-content {
      display: none;
      animation: fadeIn 1s ease;
    }

    .tab-content.active {
      display: block;
    }

    .requirements {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 25px;
    }

    .requirement {
      flex: 1 1 300px;
      background: white;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 6px 16px rgba(0,0,0,0.1);
      animation: fadeUp 1.3s ease;
      transition: transform 0.3s ease;
    }

    .requirement:hover {
      transform: translateY(-6px);
    }

    .requirement i {
      font-size: 1.8rem;
      color: #ffae00ff;
      margin-bottom: 12px;
    }

    .requirement h3 {
      margin-bottom: 12px;
      font-size: 1.2rem;
      color: #333;
    }

    .requirement ul {
      list-style: none;
      padding-left: 0;
    }

    .requirement ul li {
      margin-bottom: 8px;
      line-height: 1.5;
      color: #444;
    }

    /* Signup Button */
    .signup-btn {
      display: inline-block;
      padding: 15px 35px;
      font-size: 18px;
      background: #ffb700ff;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      transition: background 0.3s ease, transform 0.3s ease;
      margin-top: 30px;
      animation: fadeIn 2s ease;
    }

    .signup-btn:hover {
      background: #b39800ff;
      transform: scale(1.05);
    }

    /* Animations */
    @keyframes fadeIn {
      from {opacity: 0;}
      to {opacity: 1;}
    }

    @keyframes slideDown {
      from {transform: translateY(-30px); opacity: 0;}
      to {transform: translateY(0); opacity: 1;}
    }

    @keyframes zoomIn {
      from {transform: scale(0.8); opacity: 0;}
      to {transform: scale(1); opacity: 1;}
    }

    @keyframes fadeUp {
      from {transform: translateY(30px); opacity: 0;}
      to {transform: translateY(0); opacity: 1;}
    }

    /* Responsive */
    @media (max-width: 768px) {
      .benefits, .requirements {
        flex-direction: column;
        align-items: center;
      }
      .tab {
        margin: 5px;
      }
    }
  </style>
</head>
<body>

  <?php include 'navbar.php'; ?>

  <!-- WHY DRIVE WITH US -->
  <section class="why-drive">
    <h2>Why drive with us</h2>
    <img src="uploads/driv.png" alt="Driver Illustration">
    <div class="benefits">
      <div class="benefit">
        <i class="fa-regular fa-calendar"></i>
        <h3>Set your own hours</h3>
        <p>You decide when and how often you drive.</p>
      </div>
      <div class="benefit">
        <i class="fa-solid fa-money-bill-wave"></i>
        <h3>Get paid fast</h3>
        <p>Weekly payments in your bank account.</p>
      </div>
      <div class="benefit">
        <i class="fa-solid fa-headset"></i>
        <h3>Get support at every turn</h3>
        <p>If there’s anything that you need, you can reach us anytime.</p>
      </div>
    </div>
  </section>

  <!-- SIGNUP REQUIREMENTS -->
  <section class="signup-section">
    <h2>Here's what you need to sign up</h2>

    <!-- Tabs -->
    <div class="tabs">
      <div class="tab active" onclick="openTab(event, 'drive')">To drive</div>
      <div class="tab" onclick="openTab(event, 'deliver')">To deliver</div>
    </div>

    <!-- To drive content -->
    <div id="drive" class="tab-content active">
      <div class="requirements">
        <div class="requirement">
          <i class="fa-regular fa-star"></i>
          <h3>Requirements</h3>
          <ul>
            <li>Be at least 18 years old</li>
            <li>Clear a background screening</li>
          </ul>
        </div>
        <div class="requirement">
          <i class="fa-regular fa-file-lines"></i>
          <h3>Documents</h3>
          <ul>
            <li>Valid driver’s license (private or commercial)</li>
            <li>Proof of residency in your city/state</li>
            <li>Car documents (insurance, registration, permit)</li>
          </ul>
        </div>
        <div class="requirement">
          <i class="fa-regular fa-square-check"></i>
          <h3>Signup process</h3>
          <ul>
            <li>Visit the nearest Partner Seva Kendra</li>
            <li>Submit documents and photo</li>
            <li>Provide information for a background check</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- To deliver content -->
    <div id="deliver" class="tab-content">
      <div class="requirements">
        <div class="requirement">
          <i class="fa-solid fa-bicycle"></i>
          <h3>Requirements</h3>
          <ul>
            <li>Be at least 18 years old</li>
            <li>Have a bike, scooter, or cycle</li>
          </ul>
        </div>
        <div class="requirement">
          <i class="fa-regular fa-id-card"></i>
          <h3>Documents</h3>
          <ul>
            <li>Valid government-issued ID</li>
            <li>Proof of residency in your city/state</li>
          </ul>
        </div>
        <div class="requirement">
          <i class="fa-solid fa-user-check"></i>
          <h3>Signup process</h3>
          <ul>
            <li>Register online or at the nearest center</li>
            <li>Upload documents and photo</li>
            <li>Complete background verification</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Signup Button -->
    <div style="text-align: center;">
      <a href="add_driver.php" class="signup-btn">🚗Sign Up to Drive</a>
    </div>
  </section>

  <script>
    function openTab(evt, tabId) {
      let tabs = document.querySelectorAll(".tab");
      let contents = document.querySelectorAll(".tab-content");

      tabs.forEach(tab => tab.classList.remove("active"));
      contents.forEach(content => content.classList.remove("active"));

      evt.currentTarget.classList.add("active");
      document.getElementById(tabId).classList.add("active");
    }
  </script>

  <?php include 'footer.php'; ?>
</body>
</html>

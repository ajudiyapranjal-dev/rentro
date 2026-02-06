<?php 
session_start(); 
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>How Rentro Works</title>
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
      background: #f9f9f9;
      color: #333;
      line-height: 1.6;
      overflow-x: hidden;
    }

    /* Hero Section */
    .hero {
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                  url("https://images.unsplash.com/photo-1502877338535-766e1452684a") center/cover no-repeat;
      text-align: center;
      padding: 100px 20px;
      color: white;
      animation: fadeInHero 2s ease-in-out;
    }

    .hero h1 {
      font-size: 3rem;
      margin-bottom: 15px;
      animation: slideUp 1.5s ease forwards;
    }

    .hero p {
      font-size: 1.3rem;
      opacity: 0;
      animation: fadeIn 2s ease forwards 0.8s;
    }

    /* Steps Section */
    .steps {
      text-align: center;
      padding: 60px 20px;
      background: #fff;
      animation: fadeInUp 1.5s ease-in-out;
    }

    .steps h2 {
      font-size: 2rem;
      margin-bottom: 40px;
      color: #222;
    }

    .step-container {
      display: flex;
      justify-content: center;
      gap: 40px;
      flex-wrap: wrap;
    }

    .step {
      background: #f1f5f9;
      padding: 30px 20px;
      border-radius: 15px;
      width: 280px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      text-align: center;
      opacity: 0;
      transform: translateY(40px);
      animation: fadeInUp 1.2s ease forwards;
    }

    .step:nth-child(1) { animation-delay: 0.3s; }
    .step:nth-child(2) { animation-delay: 0.6s; }
    .step:nth-child(3) { animation-delay: 0.9s; }

    .step i {
      font-size: 2.5rem;
      color: #ffd500ff;
      margin-bottom: 15px;
      animation: zoomIn 1.5s ease;
    }

    .step h3 {
      font-size: 1.4rem;
      margin-bottom: 10px;
      color: #111;
    }

    .step p {
      font-size: 1rem;
      color: #555;
    }

    .step:hover {
      transform: translateY(-8px) scale(1.05);
      box-shadow: 0px 10px 20px rgba(0,0,0,0.15);
    }

    /* CTA Section */
    .cta {
      text-align: center;
      padding: 70px 20px;
      background: linear-gradient(135deg, #ffeb0cff, #ff8800);
      color: white;
      animation: fadeIn 2s ease-in-out;
    }

    .cta h2 {
      font-size: 2rem;
      margin-bottom: 25px;
      animation: slideUp 1.5s ease forwards;
    }

    .cta a {
      display: inline-block;
      padding: 14px 30px;
      background: white;
      color: #f5d000ff;
      font-size: 1.1rem;
      font-weight: bold;
      border-radius: 30px;
      text-decoration: none;
      transition: all 0.3s ease;
      animation: fadeIn 2s ease forwards 0.6s;
    }

    .cta a:hover {
      background: #222;
      color: white;
    }

    /* Animations */
    @keyframes fadeInHero {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes slideUp {
      from { transform: translateY(40px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(40px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes zoomIn {
      from { transform: scale(0.7); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }

    /* Responsive */
    @media (max-width: 768px) {
      .step-container {
        flex-direction: column;
        align-items: center;
      }

      .hero h1 {
        font-size: 2.2rem;
      }

      .hero p {
        font-size: 1.1rem;
      }
    }
  </style>
</head>
<body>
  <?php include 'navbar.php';?>

  <!-- Hero Section -->
  <section class="hero">
    <h1>How Rentro Works</h1>
    <p>Simple steps to book your ride</p>
  </section>

  <!-- Steps Section -->
  <section class="steps">
    <h2>Your Ride in 3 Easy Steps</h2>
    <div class="step-container">

      <div class="step">
        <i class="fa-solid fa-map-location-dot"></i>
        <h3>1. Enter Ride Details</h3>
        <p>Select pickup & drop-off location, date and time for your ride.</p>
      </div>

      <div class="step">
        <i class="fa-solid fa-car-side"></i>
        <h3>2. Choose Your Cab</h3>
        <p>Browse available cabs, compare prices, and pick the one you like.</p>
      </div>

      <div class="step">
        <i class="fa-solid fa-credit-card"></i>
        <h3>3. Confirm & Ride</h3>
        <p>Pay securely online or in cash, sit back, and enjoy the trip.</p>
      </div>

    </div>
  </section>

  <!-- CTA Section -->
  <section class="cta">
    <h2>Book your first ride with Rentro today!</h2>
    <a href="home.php">Book Now</a>
  </section>

  <?php include 'footer.php';?>
</body>
</html>

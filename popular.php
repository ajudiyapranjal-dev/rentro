<?php
// routes.php - static PHP page (just outputs HTML)
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Popular Routes - Gujarat Cab Service</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #f9f9f9;
      color: #333;
    }
    h2 {
      text-align: center;
      padding: 20px;
      font-size: 24px;
      background: #ffbf00ff;
      color: white;
      margin: 0;
    }
    .container {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      padding: 30px;
      max-width: 1200px;
      margin: auto;
    }
    .card {
      background: white;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }
    .card h3 {
      margin-bottom: 15px;
      font-size: 20px;
      color: #ffaa00ff;
      border-bottom: 2px solid #eee;
      padding-bottom: 8px;
    }
    ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    ul li {
      margin: 8px 0;
      position: relative;
      padding-left: 20px;
      cursor: pointer;
      transition: color 0.3s;
    }
    ul li::before {
      content: "🔗";
      position: absolute;
      left: 0;
    }
    ul li:hover {
      color: #ffcc00ff;
    }

    /* Animation fade-in */
    .card {
      opacity: 0;
      transform: translateY(20px);
      animation: fadeInUp 0.8s ease forwards;
    }
    .card:nth-child(1) { animation-delay: 0.2s; }
    .card:nth-child(2) { animation-delay: 0.4s; }
    .card:nth-child(3) { animation-delay: 0.6s; }

    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>
<body>
    <?php include 'navbar.php';?>
  <h2>Popular Cab Routes in Gujarat & Beyond</h2>

  <div class="container">
    <!-- Column 1 -->
    <div class="card">
      <h3>Rajkot to One-Ways </h3>
      <ul>
        <li>Rajkot to Ahmedabad</li>
        <li>Rajkot to Surat</li>
        <li>Rajkot to Baroda</li>
        <li>Rajkot to Bhavnagar</li>
        <li>Rajkot to Gandhinagar</li>
        <li>Rajkot to Jamnagar</li>
        <li>Rajkot to Anand</li>
        <li>Rajkot to Mehsana</li>
        <li>Rajkot to Bhuj</li>
        <li>Rajkot to Junagadh</li>
        <li>Rajkot to Valsad</li>
        <li>Rajkot to Bharuch</li>
        <li>Rajkot to Palanpur</li>
        <li>Rajkot to Porbandar</li>
      </ul>
    </div>

    <!-- Column 2 -->
    <div class="card">
      <h3>Cab From Rajkot To All Airport</h3>
      <ul>
        <li>Sardar Vallabhbhai Patel International Airport,Ahmedabad</li>
        <li>Surat International Airport , Surat</li>
        <li>Vadodara Airport , Vadodara</li>
        <li>Rajkot International Airport , Rajkot</li>
        <li>Jamnagar Airport , Jamnagar</li>
        <li>Bhavnagar Airport , Bhavnagar</li>
        <li>Porbandar Airport, Porbandar</li>
        <li>Bhuj Airport (Shyamji Krishna Verma Airport), Bhuj</li>
        <li>Kandla Airport, Kandla</li>
        <li>Keshod Airport , Keshod</li>
       
      </ul>
    </div>

    <!-- Column 3 -->
    <div class="card">
      <h3>Popular Routes Outside Gujarat</h3>
      <ul>
        <li>Rajkot to Jaipur</li>
        <li>Rajkot to Udaipur</li>
        <li>Rajkot to Mount Abu</li>
        <li>Rajkot to Mumbai</li>
        <li>Rajkot to Pune</li>
        <li>Rajkot to Nashik</li>
        <li>Rajkot to Indore</li>
        <li>Rajkot to lonavala</li>
        <li>Rajkot to Delhi</li>
        <li>Rajkot to Amrutsar</li>
        <li>Rajkot to banglor</li>
        <li>Rajkot to Hariyana</li>
        <li>Rajkot to Chandigadh</li>
        <li>Rajkot to Agra</li>
      </ul>
    </div>
  </div>
  <?php include 'footer.php';?>
</body>
</html>

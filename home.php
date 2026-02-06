<?php
include("connection.php");
 include 'navbar.php';
$trip_type = $_GET['trip'] ?? 'oneway'; // Default tab


$airports = [];
$sql = "SELECT airport_name FROM airports";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $airports[] = $row['airport_name'];
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Cab Booking</title>
  <link rel="stylesheet" href="style.css">
  <style>
  .suggestions {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 20px;
}   
 body {
      font-family: Arial, sans-serif;
      background: #000000ff;
      margin: 0;
      padding: 20px;
    }
    h1 {
      text-align: center;
      margin-bottom: 30px;
    }
    .container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }
    .card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(255, 255, 255, 0.99);
      padding: 20px;
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      animation: fadeInUp 1s ease;
    }
    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 8px 20px rgba(11, 11, 11, 1);
    }
    .card img {
      width: 80px;
      height: auto;
      margin: 15px 0;
      animation: float 2s infinite ease-in-out;
    }
    .card h3 {
      margin: 10px 0;
      font-size: 20px;
      color: #030303ff;
    }
    .card p {
      font-size: 14px;
      color: #000000ff;
      margin-bottom: 20px;
    }
    .btn {
      display: inline-block;
      padding: 6px 1px;
      background: black;
      color: #ffffffff;
      border-radius: 25px;
      text-decoration: none;
      transition: background 0.3s;
    }
    
    .btn:hover {
      background: #444;
    }
    /* Animations */
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-8px); }
    }
    .road {
    position: relative;
    width: 100%;
    height: 120px;
    background: white;
    overflow: hidden;
}

.stripe {
    position: absolute;
    bottom: 0;
    width: 200%;
    height: 20px;
    background: repeating-linear-gradient(
        to right,
        #f3be11ff 0 20px,
        white 20px 40px
    );
    animation: moveRoad 10s linear infinite;
}

.cab {
    position: absolute;
    bottom: 20px;
    left: -200px;
    width: 160px;
    height: auto;
    animation: moveCab 12s linear infinite; /* slower + looping */
}

@keyframes moveRoad {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}

@keyframes moveCab {
    0%   { left: -200px; }   /* start outside left */
    100% { left: 110%; }     /* exit right */
}
     .section {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 60px 10%;
      background: #f9f9f9;
    }

    .section img {
      width: 750px;
      height: 600px;
      border-radius: 20px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.2);
      animation: fadeInLeft 1.5s ease;
    }

    .content {
      margin-left: 50px;
      animation: fadeInRight 1.5s ease;
    }

    .content h2 {
      font-size: 28px;
      margin-bottom: 20px;
      color: #222;
    }

    .content p {
      font-size: 16px;
      margin-bottom: 20px;
      line-height: 1.6;
      color: #444;
    }

    .content strong {
      display: block;
      margin-top: 15px;
      font-size: 18px;
      color: #000;
    }

    .btn {
      display: inline-block;
      padding: 10px 10px;
      background: #ffc107;
      border: none;
      border-radius: 3px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
      text-decoration: none;
      color: black;
    }

    .btn:hover {
      background: #ff9800;
      transform: scale(1.05);
      box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
    }
       .section {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 60px 10%;
      background: #000000ff;
    }

    .section img {
      width: 750px;
      height: 600px;
      border-radius: 20px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.2);
      animation: fadeInLeft 1.5s ease;
       color: #fffefeff;
    }

    .content {
      margin-left: 50px;
      animation: fadeInRight 1.5s ease;
       color: #fffefeff;
    }
    

    .content h2 {
      font-size: 28px;
      margin-bottom: 20px;
      color: #ffffffff;
    }

    .content p {
      font-size: 16px;
      margin-bottom: 20px;
      line-height: 1.6;
      color: #ffffffff;
    }

    .content strong {
      display: block;
      margin-top: 15px;
      font-size: 18px;
      color: #ffffffff;
    }

    .btn {
      display: inline-block;
      padding: 10px 10px;
      background: #ffc107;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
      text-decoration: none;
      color: black;
      margin-top: 20px;
    }

    .btn:hover {
      background: #ff9800;
      transform: scale(1.05);
      box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
    }
    body {
  font-family: Arial, sans-serif;
  margin: 0;
  padding: 0;
}

.service-section {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 30px;
  padding: 60px;
  background: #000000ff;
}

.service-text {
  flex: 1;
   color: #fffefeff;
}

.service-text h2 {
  font-size: 28px;
  margin-bottom: 20px;
   color: #fffefeff;
}

.service-text h3 {
  margin-top: 20px;
  font-size: 20px;
  font-weight: bold;
}

.service-text p {
  margin: 8px 0 15px;
  color: #fffefeff;
}

.service-image {
  flex: 1;
  text-align: right;
}

.service-image img {
  max-width: 110%;
  border-radius: 15px;
}

/* Book button */
.book-btn {
  background: #fcb900;
  color: #000;
  border: none;
  padding: 14px 24px;
  font-size: 16px;
  font-weight: bold;
  border-radius: 5px;
  cursor: pointer;
  transition: transform 0.3s ease, background 0.3s ease;
}

.book-btn:hover {
  background: #e0a800;
  transform: scale(1.05);
}


    /* Responsive for mobile */
    @media (max-width: 900px) {
      .section {
        flex-direction: column;
        text-align: center;
      }
      .content {
        margin-left: 0;
        margin-top: 30px;
      }
      .section img {
        width: 100%;
        max-width: 350px;
      }
    }

    /* Animations */
    @keyframes fadeInLeft {
      from { opacity: 0; transform: translateX(-50px); }
      to { opacity: 1; transform: translateX(0); }
    }

    @keyframes fadeInRight {
      from { opacity: 0; transform: translateX(-50px); }
      to { opacity: 1; transform: translateX(0); }
    }
    


  </style>
</head>

<body>

<div class="background">
  <div class="form-container">

    <!-- Trip type buttons -->
    <div class="tab-selector">
      <a href="?trip=oneway" class="<?= $trip_type=='oneway' ? 'active':'' ?>">ONE WAY</a>
      <a href="?trip=roundtrip" class="<?= $trip_type=='roundtrip' ? 'active':'' ?>">ROUND TRIP</a>
      <a href="?trip=local" class="<?= $trip_type=='local' ? 'active':'' ?>">LOCAL</a>
      <a href="?trip=airport" class="<?= $trip_type=='airport' ? 'active':'' ?>">AIRPORT</a>
    </div>

    <!-- Load related form -->
    <?php
      if ($trip_type == 'oneway') {
          include("forms/oneway_form.php");
      } elseif ($trip_type == 'roundtrip') {
          include("forms/roundtrip_form.php");
      } elseif ($trip_type == 'local') {
          include("forms/local_form.php");
      } elseif ($trip_type == 'airport') {
          include("forms/airport_form.php");
      }
    ?>

  </div>
</div>

<div class="service-section">
  <div class="service-text" data-aos="fade-right">
    <h2>Rentro - Best roundtrip taxi service in India</h2>

    <h3>One-Way cab fare</h3>
    <p>No return fare • No over-pricing • No hidden charges • Minimal advance</p>

    <h3>Cabs availability</h3>
    <p>No last minute surprises • Large pool of cabs • All seasons, All routes cab for roundtrip</p>

    <h3>Assured Luggage Space</h3>
    <p>Either carrier or boot space • No worries of CNG car boot space</p>

    <h3>Pet Friendly Cab</h3>
    <p>Travel with your loved ones • Dog / Cat / Birds</p>

     <a href="home.php" class="btn">BOOK ROUNDTRIP CAB</a>
  </div>

  <div class="service-image" data-aos="fade-left">
    <img src="round.png" alt="Cab Taxi Service">
  </div>
</div>
<script>
  // Initialize AOS
  AOS.init({
    duration: 1200, // animation duration
    once: true      // run only once
  });
</script>




<div class="section">
  <!-- Left Image -->
  <img src="family_car.png" alt="Family in Car">

  <!-- Right Content -->
  <div class="content">
    <h1>Why travel with Rentro ?</h1>

    <strong>Clean Car</strong>
    <p>Sanitised Post-Ride • Professionally Cleaned • Odour-Free</p>

    <strong>Transparent Billing</strong>
    <p>Simple Pricing • No Night Charges • No Driver Charges</p>

    <strong>Reliable Service</strong>
    <p>Immediate Driver Details • On Time • Thousands of Cabs</p>

    <strong>Professional Drivers</strong>
    <p>Gentle, Well-Behaved • Verified & Trained • Customer-Centric</p>

    <strong>Services</strong>
    <p> Oundtrip Cab Booking • One-way Cabs • Local Car Rental • Airport Transfers</p>

    <a href="home.php" class="btn">BOOK CAB</a>
  </div>
</div>
<div class="road">
    <div class="stripe"></div>
    <!-- Cab Image -->
    <img src="cabs.png" alt="Cab" class="cab">
</div>
<h1>Suggestions</h1>
 <div class="container">
    <!-- Ride -->
    <div class="card">
      <img src="https://img.icons8.com/ios-filled/100/car.png" alt="Ride">
      <h3>Ride</h3>
      <p>Go anywhere with Uber. Request a ride, hop in, and go.</p>
      <a href="ride.php" class="btn">Details</a>
    </div>

    <!-- Reserve -->
    <div class="card">
      <img src="https://img.icons8.com/ios-filled/100/calendar.png" alt="Reserve">
      <h3>Reserve</h3>
      <p>Reserve your ride in advance so you can relax on the day of your trip.</p>
      <a href="reserve.php" class="btn">Details</a>
    </div>

    <!-- Intercity -->
    <div class="card">
      <img src="https://img.icons8.com/ios-filled/100/road.png" alt="Intercity">
      <h3>Intercity</h3>
      <p>Get convenient, affordable outstation cabs anytime at your door.</p>
      <a href="intercity.php" class="btn">Details</a>
    </div>

    <!-- Bike -->
    <div class="card">
      <img src="https://img.icons8.com/ios-filled/100/airport.png" alt="Bike">
      <h3>airport</h3>
      <p>Get affordable motorbike rides in minutes at your doorstep.</p>
      <a href="airport.php" class="btn">Details</a>
    </div>
  </div>

<?php include 'footer.php';?>
</body>
</html>

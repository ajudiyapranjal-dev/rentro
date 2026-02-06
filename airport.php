<?php
// airport.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Airport Rides</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f7f9;
            color: #333;
        }

        header {
            background-color: #ffcc00ff;
            color: white;
            text-align: center;
            padding: 50px 20px;
            animation: slideDown 1s ease-out;
        }
        header h1 {
            margin: 0;
            font-size: 36px;
        }
        header p {
            margin-top: 15px;
            font-size: 18px;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .section {
            background-color: #fff;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s forwards;
        }
        .section:nth-child(1) { animation-delay: 0.2s; }
        .section:nth-child(2) { animation-delay: 0.4s; }

        h2 {
            color: #ffbb00ff;
            margin-top: 0;
        }

        p {
            font-size: 16px;
            line-height: 1.6;
        }

        .button {
            display: inline-block;
            padding: 12px 25px;
            margin-top: 15px;
            background-color: #efd005ff;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .button:hover {
            background-color: #dbb302ff;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        footer {
            text-align: center;
            padding: 20px 0;
            background-color: #333;
            color: white;
            margin-top: 40px;
        }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
<?php include 'navbar.php';?>
<header>
    <h1>Airport Rides</h1>
    <p>Get affordable rides to and from the airport in minutes at your doorstep.</p>
</header>

<div class="container">

    <div class="section">
        <h2>Why Choose Our Airport Rides?</h2>
        <p>Our airport cab services are designed to provide a safe, reliable, and hassle-free ride. Avoid last-minute stress, traffic, and parking issues. Simply book your ride and our professional drivers will ensure you reach your airport destination on time.</p>
    </div>

    <div class="section">
        <h2>Book Your Airport Ride</h2>
        <p>Select your pickup location, choose your vehicle type, and schedule your ride. Enjoy peace of mind with confirmed airport rides anytime.</p>
        <a href="home.php" class="button">Book Now</a>
    </div>

</div>

<footer>
    &copy; <?php echo date('Y'); ?> Rentro Cabs. All rights reserved.
</footer>

</body>
</html>

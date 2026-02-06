<?php
// outgoing_trip.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outgoing Trip - Intercity Cabs</title>
    <style>
        /* Reset & Body */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f7f9;
            color: #333;
        }

        header {
            background-color: #ffb700ff;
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
            color: #ffa600ff;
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
            background-color: #ffc400ff;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .button:hover {
            background-color: #000000ff;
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
    <h1>Outgoing Trip</h1>
    <p>Get convenient, affordable outstation cabs anytime at your door.</p>
</header>

<div class="container">

    <div class="section">
        <h2>Why Choose Our Outstation Cabs?</h2>
        <p>Our intercity cab services provide comfortable, safe, and reliable rides for all your outstation trips. You can book your ride anytime and travel without stress. Our drivers are experienced and vehicles are well-maintained to ensure a smooth journey.</p>
    </div>

    <div class="section">
        <h2>Book Your Outgoing Trip</h2>
        <p>Simply select your pickup and drop locations, choose the date and cab type, and confirm your booking. Enjoy the convenience of having a cab ready at your doorstep for any intercity trip.</p>
        <a href="home.php" class="button">Book Now</a>
    </div>

</div>

<footer>
    &copy; <?php echo date('Y'); ?> Rentro Cabs. All rights reserved.
</footer>

</body>
</html>

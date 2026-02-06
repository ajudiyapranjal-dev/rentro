<?php
// reserve.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserve Your Ride</title>
    <style>
        /* Reset & Basic Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f0f4f8;
            color: #333;
            overflow-x: hidden;
        }
        header {
            background-color: #ffd500ff;
            color: white;
            padding: 40px 20px;
            text-align: center;
            animation: slideDown 1s ease-out;
        }
        header h1 {
            margin: 0;
            font-size: 36px;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .section {
            background-color: white;
            padding: 30px;
            margin-bottom: 30px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            opacity: 0;
            transform: translateY(50px);
            animation: fadeInUp 1s forwards;
        }

        .section:nth-child(1) { animation-delay: 0.2s; }
        .section:nth-child(2) { animation-delay: 0.4s; }
        .section:nth-child(3) { animation-delay: 0.6s; }
        .section:nth-child(4) { animation-delay: 0.8s; }

        h2 {
            color: #ffc400ff;
            margin-top: 0;
        }

        ul, ol {
            line-height: 1.8;
        }

        .button {
            display: inline-block;
            padding: 14px 30px;
            background-color: #f99c06ff;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            margin-top: 15px;
        }
        .button:hover {
            background-color: #e4c00bff;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 40px;
        }

        /* Animations */
        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(50px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes slideDown {
            0% {
                opacity: 0;
                transform: translateY(-50px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
<?php include 'navbar.php';?>
<header>
    <h1>Reserve Your Ride</h1>
</header>

<div class="container">

    <!-- Introduction -->
    <div class="section">
        <h2>Plan Ahead, Relax on Your Trip</h2>
        <p>Reserve your ride in advance so you can relax and enjoy your trip without any last-minute stress. Booking ahead ensures your vehicle is ready at your preferred time and location.</p>
    </div>

    <!-- Benefits -->
    <div class="section">
        <h2>Why Reserve in Advance?</h2>
        <ul>
            <li>Guaranteed ride at your chosen time.</li>
            <li>Avoid waiting for available cabs during peak hours.</li>
            <li>Choose the cab type that suits your needs.</li>
            <li>Flexible cancellation or rescheduling options.</li>
            <li>Peace of mind for important trips or events.</li>
        </ul>
    </div>

    <!-- Steps -->
    <div class="section">
        <h2>How to Reserve Your Ride</h2>
        <ol>
            <li>Enter your pickup and drop-off locations.</li>
            <li>Select the date and time for your trip.</li>
            <li>Choose your preferred cab type.</li>
            <li>Confirm your booking and payment.</li>
            <li>Receive instant confirmation via email or SMS.</li>
        </ol>
    </div>

    <!-- Call to Action -->
    <div class="section" style="text-align:center;">
        <h2>Ready to Book?</h2>
        <p>Click below to reserve your ride and enjoy a hassle-free journey!</p>
        <a href="home.php" class="button">Reserve Now</a>
    </div>

</div>

<footer>
    &copy; <?php echo date('Y'); ?> Rentro Cabs. All rights reserved.
</footer>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Cab Booking System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f1f1ff;
            margin: 0;
            padding: 0;
            display: flex;
            height: 100vh;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            text-align: center;
        }

        h1 {
            margin-bottom: 30px;
            color: #333;
        }

        .btn {
            display: inline-block;
            padding: 15px 30px;
            margin: 10px;
            font-size: 18px;
            color: white;
            background-color: #007BFF;
            text-decoration: none;
            border-radius: 5px;
            transition:  0.3s;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        .footer {
            margin-top: 20px;
            font-size: 14px;
            color: #888;
        }
    </style>
</head>
<body>
 
<div class="container">
    <h1>Welcome to Online Cab Booking system</h1>
    <a href="login.php" class="btn">Admin</a>
    <a href="register.php" class="btn">User</a> 
    <div class="footer">
        &copy; <?php echo date("Y"); ?> Cab Booking System
    
    </div>
</div>

</body>
</html>

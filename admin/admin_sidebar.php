

<!DOCTYPE html>
<html>
<head>

    <title>Admin Dashboard - Cab Booking</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            height: 100vh;
            background: #070707ff;
            color: #fff;
            padding-top: 20px;
        }

        .sidebar a {
            color: #fff;
            padding: 12px;
            display: block;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #4f1faf;
        }

        .dashboard-box {
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 20px;
            text-align: center;
            color: white;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            animation: fadeInUp 0.7s ease-in-out;
        }

        @keyframes fadeInUp {
            0% {opacity: 0; transform: translateY(20px);}
            100% {opacity: 1; transform: translateY(0);}
        }

        .dashboard-box:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        .dashboard-box i {
            font-size: 30px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
   

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <h4 class="text-center mb-4"><i class="fas fa-taxi"></i> Rentro</h4>
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="add_category.php"><i class="fas fa-th"></i> Manage Cabs</a>
            <a href="Driver.php"><i class="fas fa-id-badge"></i> Driver</a>
            <a href="contectus.php"><i class="fas fa-envelope"></i> contect us</a>
           <a href="privacy_policy.php"><i class="fas fa-cogs"></i> privacy policy</a>
            <a href="Logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            
        </div>
       

</body>
</html>



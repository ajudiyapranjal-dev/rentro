<?php
// db_connect.php - Connect to MySQL
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "rentro";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

function getCount($conn, $query) {
    $result = $conn->query($query);
    if (!$result) {
        die("Query error: " . $conn->error . " | SQL: " . $query);
    }
    return $result->fetch_assoc()["total"];
}

$data = [
    "categorie" => [
        "count" => getCount($conn, "SELECT COUNT(*) as total FROM booking"),
        "href" => "view_categories.php"
    ],
    "available_cabs" => [
        "count" => getCount($conn, "SELECT COUNT(*) as total FROM available_cab"),
        "href" => "available_cab.php"
    ],
    "registered_clients" => [
        "count" => getCount($conn, "SELECT COUNT(*) as total FROM users"),
        "href" => "register_clients.php"
    ],
    "bookings_made" => [
        "count" => getCount($conn, "SELECT COUNT(*) as total FROM bookings"),
        "href" => "booking.php"
    ],

    "system_users" => [
        "count" => getCount($conn, "SELECT COUNT(*) as total FROM system_users"),
        "href" => "system_user.php"
    ]
    ];


$icons = [
    "categories" => ["fa-circle", "#6f42c1"],
    "available_cabs" => ["fa-taxi", "#fd7e14"],
    "registered_clients" => ["fa-users", "#007bff"],
    "bookings_made" => ["fa-bookmark", "#17a2b8"],
    "system_users" => ["fa-user-cog", "#e83e8c"]
];
// Fetch driver statuses
$drivers = $conn->query("SELECT name, status FROM drivers LIMIT 7"); 


?>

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
            height: 150vh;
            background: #070707ff;
            color: #c5b12eff;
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
         body { 
    background: #f8f9fa; 
}

.card { 
    border-radius: 15px; 
    box-shadow: 10 5px 5px rgba(0,0,0,0.1); 
    padding: 15px; 
    margin: 10px 10;
}

.driver-status { 
    display: baseline; 
    align-items: center;   /* fixed: replaced "right" with "center" */
    justify-content: space-between; 
    margin-bottom: 15px; 
}

.driver-status img { 
    width: 40px; 
    height: 40px; 
    border-radius: 50%; 
    margin-right: 10px;    /* better for responsiveness */
}

.driver-name { 
    font-weight: bold; 
    font-size: 16px; 
}

.status-active { 
    color: green; 
    font-weight: 600; 
}

.status-deactive { 
    color: red; 
    font-weight: 600; 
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

        <!-- Dashboard Content -->
        <div class="col-md-10 p-4">
            <h2>Cab Booking Dashboard</h2>
            <div class="row">
                <?php
                foreach ($data as $key => $info) {
                    if (!isset($icons[$key])) continue;

                    $icon = $icons[$key][0];
                    $color = $icons[$key][1];
                    $title = ucwords(str_replace("_", " ", $key));
                    $count = $info['count'] ?? 0;
                    $href = $info['href'] ?? "#";

                    echo "
                    <div class='col-md-4'>
                        <a href='$href' style='text-decoration: none;'>
                            <div class='dashboard-box' style='background-color: $color;'>
                                <i class='fas $icon'></i>
                                <h5>$title</h5>
                                <h2>$count</h2>
                            </div>
                        </a>
                    </div>
                    ";
                }
                ?>
            </div>
        </div>
    </div>
</div>


        <!-- Active Drivers -->
        <div class="col-md-12">
            <div class="card p-1">
                <h5>Active Driver's Status</h5>
                <hr>
                <?php while($row = $drivers->fetch_assoc()) { ?>
                    <div class="driver-status">
                        <div class="d-flex align-items-center">
                            <img src="https://i.pravatar.cc/40?u=<?php echo $row['name']; ?>" alt="">
                            <span class="driver-name"><?php echo $row['name']; ?></span>
                        </div>
                        <span class="<?php echo ($row['status']=='Active')?'status-active':'status-deactive'; ?>">
                            <?php echo $row['status']; ?>
                        </span>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>



</body>
</html>


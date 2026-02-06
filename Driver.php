<?php
// db_connect.php
$conn = new mysqli("localhost", "root", "", "Cab_Booking");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Driver Management</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: #f7f7f7;
        }
        .container {
            animation: slideFadeIn 0.8s ease-in-out;
        }
        @keyframes slideFadeIn {
            0% {
                transform: translateY(30px);
                opacity: 0;
            }
            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .table-hover tbody tr:hover {
            background-color: #e8f0fe;
            transition: background-color 0.3s ease;
        }

        .animated-row {
            animation: fadeInUp 0.5s ease forwards;
            opacity: 0;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn-primary, .btn-warning, .btn-danger {
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }

        .btn-danger:hover {
            background-color: #c82333;
            transform: scale(1.05);
        }

        .btn-warning:hover {
            background-color: #e0a800;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
 <?php include "admin_sidebar.php"; ?>


<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">🚗 Driver List</h2>
        <a href="add_driver.php" class="btn btn-primary shadow">➕ Add Driver</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover bg-white shadow-sm rounded">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Driver Name</th>
                    <th>Phone</th>
                    <th>License No</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM drivers");
                $delay = 0;
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr class='animated-row' style='animation-delay: " . ($delay += 0.1) . "s'>
                            <td>{$row['driver_id']}</td>
                            <td>{$row['name']}</td>
                            <td>{$row['phone']}</td>
                            <td>{$row['license_no']}</td>
                            <td>{$row['status']}</td>
                            <td>
                                <a href='edit_driver.php?id={$row['driver_id']}' class='btn btn-sm btn-warning'>✏️ Edit</a>
                                <a href='delete_driver.php?id={$row['driver_id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure to delete this driver?')\">🗑️ Delete</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center'>No drivers found.</td></tr>";
                }
                $conn->close();
                ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>

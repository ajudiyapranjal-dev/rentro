<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "rentro");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Privacy Policy - Admin Panel</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      display: flex;
      background: #f8f9fa;
    }

    /* Sidebar */
    .sidebar {
      width: 400px;
      background: #343a40;
      color: white;
      min-height: 100vh;
      padding: 20px 15px;
      position: fixed;
      top: 0;
      left: 0;
    }

    .sidebar h2 {
      text-align: center;
      margin-bottom: 20px;
      font-size: 22px;
    }

    .sidebar a {
      display: block;
      padding: 10px;
      margin: 5px 0;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      transition: 0.3s;
    }

    .sidebar a:hover {
      background: #495057;
    }

    /* Main Content */
    .main-content {
      margin-left: 250px;
      padding: 20px;
      flex: 1;
    }

    .card {
      background: #fff;
      border-radius: 12px;
      padding: 10px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    h1 {
      color: #007bff;
    }

    h2 {
      margin-top: 20px;
      color: #333;
    }

    p {
      line-height: 1.6;
      color: #555;
    }
  </style>
</head>
<body>

<?php include "admin_sidebar.php"; ?>
  <!-- Main Content -->
  <div class="main-content">
    <div class="card">
      <h1>Privacy Policy</h1>
      <p>
        This Privacy Policy explains how the Online Cab Booking System collects, 
        uses, and protects the personal information of our users, drivers, and clients.
      </p>

      <h2>1. Information We Collect</h2>
      <p>
        - Personal details such as name, phone number, and email.<br>
        - Booking details including pickup and drop-off locations.<br>
        - Payment information (secured through payment gateways).
      </p>

      <h2>2. How We Use Your Information</h2>
      <p>
        - To manage cab bookings and driver assignments.<br>
        - To process payments securely.<br>
        - To improve user experience in the admin panel.
      </p>

      <h2>3. Data Security</h2>
      <p>
        We use secure databases and encryption methods to protect user data 
        from unauthorized access, alteration, or disclosure.
      </p>

      <h2>4. Third-Party Sharing</h2>
      <p>
        We do not sell or share user data with third parties except as required 
        by law or for payment processing.
      </p>

      <h2>5. Updates to Privacy Policy</h2>
      <p>
        This policy may be updated from time to time. Administrators and users 
        will be notified of significant changes.
      </p>
    </div>
  </div>

</body>
</html>

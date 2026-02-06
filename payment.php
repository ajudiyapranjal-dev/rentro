<?php
session_start();
include("connection.php");

if (!isset($_GET['booking_id'])) {
    echo "Invalid request!";
    exit;
}

$booking_id = intval($_GET['booking_id']);

// Fetch booking details
$booking_sql = "SELECT b.*, c.cab_name, c.cab_type, c.price_per_km 
                FROM bookings b
                JOIN cabs c ON b.cab_id = c.id
                WHERE b.id = $booking_id";
$booking_res = mysqli_query($conn, $booking_sql);

if (!$booking_res || mysqli_num_rows($booking_res) == 0) {
    echo "Booking not found!";
    exit;
}

$booking = mysqli_fetch_assoc($booking_res);

// For demo: assume distance = 10 km
$distance = 10;
$total_amount = $distance * $booking['price_per_km'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $method = $_POST['method'];

    $sql = "INSERT INTO payments (booking_id, amount, method, status) 
            VALUES ($booking_id, $total_amount, '$method', 'Success')";
    if (mysqli_query($conn, $sql)) {
        echo "<h2>✅ Payment Successful!</h2>";
        echo "<p>Booking ID: $booking_id</p>";
        echo "<p>Amount Paid: ₹$total_amount</p>";
        echo "<a href='available_cab.php'>Book Another Cab</a>";
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Payment</title>
  <style>
    body { font-family: Arial; background:#f9f9f9; padding:30px; }
    .card { background:#fff; padding:25px; border-radius:10px; width:400px; margin:auto; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
    h2 { margin-bottom:20px; }
    p { margin:8px 0; color:#333; }
    select, button { width:100%; padding:10px; margin-top:10px; border-radius:6px; border:1px solid #ccc; }
    button { background:#3333cc; color:#fff; border:none; cursor:pointer; }
    button:hover { background:#000099; }
  </style>
</head>
<body>
  <div class="card">
    <h2>Payment</h2>
    <p><strong>Cab:</strong> <?= $booking['name'] ?> (<?= $booking['trip_type'] ?>)</p>
    <p><strong>Pickup:</strong> <?= $booking['pickup'] ?></p>
    <p><strong>Drop:</strong> <?= $booking['drop_location'] ?></p>
    <p><strong>Date:</strong> <?= $booking['booking_date'] ?> at <?= $booking['time'] ?></p>
    <p><strong>Total Fare:</strong> ₹<?= $total_amount ?></p>

    <form method="POST">
      <label>Choose Payment Method:</label>
      <select name="method" required>
        <option value="">--Select--</option>
        <option value="Cash">Cash on Delivery</option>
      </select>
      <button type="submit">Pay Now</button>
    </form>
  </div>
</body>
</html>

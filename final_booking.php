<?php
session_start();
include("connection.php");
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Redirect if user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'] ?? null;
$booking = [];
$cab = [];

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cab_id'])) {

    // Fetch POST data safely
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $cab_id = intval($_POST['cab_id']);
    $driving_option = $_POST['driving_option'] ?? '';
    $payment_method = $_POST['payment_method'] ?? 'Not Assigned';

    // Handle uploaded files
    $uploads = ['driving_licence', 'adhar_card', 'age_confirmation'];
    $uploaded_files = [];
    foreach ($uploads as $file) {
        if (!empty($_FILES[$file]['name'])) {
            $target_dir = "uploads/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);
            $filename = time() . '_' . basename($_FILES[$file]['name']);
            move_uploaded_file($_FILES[$file]['tmp_name'], $target_dir . $filename);
            $uploaded_files[$file] = $filename;
        } else {
            $uploaded_files[$file] = '';
        }
    }

    // Fetch trip info from session
    $trip = $_SESSION['trip'] ?? [];
    $trip_type     = $trip['trip_type'] ?? '';
    $pickup        = $trip['from_city'] ?? '';
    $drop_location = $trip['to_city'] ?? '';
    $booking_date  = $trip['pickup_date'] ?? '';
    $time          = $trip['pickup_time'] ?? '';
    $distance      = $trip['distance'] ?? 10; // default distance if not set

    // Validate cab exists in available_cab
    $stmtCheck = $conn->prepare("SELECT * FROM available_cab WHERE id = ?");
    $stmtCheck->bind_param("i", $cab_id);
    $stmtCheck->execute();
    $resultCab = $stmtCheck->get_result();
    if ($resultCab->num_rows === 0) {
        die("❌ Invalid cab selected.");
    }
    $cab = $resultCab->fetch_assoc();
    $stmtCheck->close();

    // Calculate fare
    $fare = ($cab['per_km'] ?? 0) * $distance;
    $status = 'Pending';

    // Insert booking
    $stmt = $conn->prepare("
        INSERT INTO bookings 
        (user_id, cab_id, trip_type, pickup, drop_location, booking_date, time, 
         name, phone, driving_option, driving_licence, adhar_card, age_confirmation, 
         fare, payment_method, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "iisssssssssssdss",
        $user_id,
        $cab_id,
        $trip_type,
        $pickup,
        $drop_location,
        $booking_date,
        $time,
        $name,
        $phone,
        $driving_option,
        $uploaded_files['driving_licence'],
        $uploaded_files['adhar_card'],
        $uploaded_files['age_confirmation'],
        $fare,
        $payment_method,
        $status
    );

    if (!$stmt->execute()) {
        die("❌ Booking failed: " . $stmt->error);
    }

    // Fetch inserted booking for display
    $booking_id = $stmt->insert_id;
    $stmt->close();

    $res_booking = $conn->prepare("
        SELECT b.*, c.cab_type, c.cab_number, c.per_km 
        FROM bookings b
        LEFT JOIN available_cab c ON b.cab_id = c.id
        WHERE b.id = ?
    ");
    $res_booking->bind_param("i", $booking_id);
    $res_booking->execute();
    $result_booking = $res_booking->get_result();
    $booking = $result_booking->fetch_assoc();
    $res_booking->close();

    // Overwrite cab info
    $cab = [
        'cab_type'   => $booking['cab_type'],
        'cab_number' => $booking['cab_number'],
        'per_km'     => $booking['per_km']
    ];

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Booking Confirmed</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
body { font-family: 'Roboto', sans-serif; background: #f4f7fb; margin:0; padding:0; }
.container { max-width: 900px; margin: 50px auto; background:#fff; padding:30px; border-radius:15px; box-shadow:0 15px 35px rgba(0,0,0,0.1); }
h1 { text-align:center; color:#28a745; margin-bottom:25px; }
.section { margin-bottom:25px; background:#eef9ff; padding:20px 25px; border-radius:12px; box-shadow:0 5px 15px rgba(0,0,0,0.05); }
.section h2 { color:#007BFF; margin-bottom:15px; }
.section p { font-size:1.1em; margin:5px 0; color:#333; }
.confirm-button { display:block; width:100%; text-align:center; margin-top:20px; padding:15px; background:#007BFF; color:white; font-size:1.2em; border:none; border-radius:10px; cursor:pointer; text-decoration:none; transition:0.3s; }
.confirm-button:hover { background:#0056b3; }
</style>
</head>
<body>

<div class="container">
    <h1>Booking Confirmed!</h1>

    <!-- Trip Details -->
    <div class="section">
        <h2>Trip Details</h2>
        <p><strong>Trip Type:</strong> <?= htmlspecialchars($booking['trip_type'] ?? '') ?></p>
        <p><strong>Pickup:</strong> <?= htmlspecialchars($booking['pickup'] ?? '') ?></p>
        <p><strong>Drop Location:</strong> <?= htmlspecialchars($booking['drop_location'] ?? '') ?></p>
        <p><strong>Booking Date:</strong> <?= !empty($booking['booking_date']) ? date("d-m-Y", strtotime($booking['booking_date'])) : '' ?></p>
        <p><strong>Time:</strong> <?= !empty($booking['time']) ? date("h:i A", strtotime($booking['time'])) : '' ?></p>
    </div>

    <!-- Cab Details -->
    <div class="section">
        <h2>Cab Details</h2>
        <p><strong>Cab:</strong> <?= htmlspecialchars($cab['cab_type'] ?? '') ?> (<?= htmlspecialchars($cab['cab_number'] ?? '') ?>)</p>
        <p><strong>Rate:</strong> ₹<?= htmlspecialchars($cab['per_km'] ?? '') ?>/km</p>
        <p><strong>Fare:</strong> ₹<?= htmlspecialchars($booking['fare'] ?? 0) ?></p>
        <p><strong>Driving Option:</strong> <?= htmlspecialchars($booking['driving_option'] ?? '') ?></p>
    </div>

    <!-- Customer Details -->
    <div class="section">
        <h2>Your Details</h2>
        <p><strong>Name:</strong> <?= htmlspecialchars($booking['name'] ?? '') ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($booking['phone'] ?? '') ?></p>
        <?php if (($booking['driving_option'] ?? '') === 'self_drive'): ?>
            <p><strong>Driving Licence:</strong> <?= htmlspecialchars($booking['driving_licence'] ?? '') ?></p>
            <p><strong>Aadhaar Card:</strong> <?= htmlspecialchars($booking['adhar_card'] ?? '') ?></p>
            <p><strong>Age Confirmation:</strong> <?= htmlspecialchars($booking['age_confirmation'] ?? '') ?></p>
        <?php endif; ?>
    </div>

    <!-- Payment Details -->
    <div class="section">
        <h2>Payment</h2>
        <p><strong>Payment Method:</strong> <?= htmlspecialchars(ucfirst($booking['payment_method'] ?? '')) ?></p>
        <p><strong>Status:</strong> <?= htmlspecialchars($booking['status'] ?? '') ?></p>
    </div>

    <a href="home.php" class="confirm-button">Back to Home</a>
</div>

</body>
</html>

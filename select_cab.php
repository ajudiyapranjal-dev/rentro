<?php
session_start();
include("connection.php");

// -------------------------------
// Fetch available cabs
// -------------------------------
$cabs = $conn->query("SELECT * FROM available_cab ORDER BY created_at DESC");

// -------------------------------
// Handle new trip selection
// -------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['user_pickup'])) {
    $from_city   = $_POST['user_pickup'];
    $to_city     = $_POST['user_drop'];
    $trip_type   = $_POST['trip_type'] ?? 'oneway';
    $pickup_date = $_POST['date'];
    $pickup_time = $_POST['time'];
    $return_date = $_POST['return_date'] ?? '';
    $hours       = $_POST['hours'] ?? '';

    $_SESSION['trip'] = [
        'trip_type'   => $trip_type,
        'from_city'   => $from_city,
        'to_city'     => $to_city,
        'pickup_date' => $pickup_date,
        'pickup_time' => $pickup_time,
        'return_date' => $return_date,
        'hours'       => $hours
    ];

    header("Location: select_cab.php");
    exit();
}

// -------------------------------
// Use session values for trip
// -------------------------------
$trip = $_SESSION['trip'] ?? [
    'trip_type'   => '',
    'from_city'   => '',
    'to_city'     => '',
    'pickup_date' => '',
    'pickup_time' => '',
    'return_date' => '',
    'hours'       => ''
];

$from_city   = $trip['from_city'];
$to_city     = $trip['to_city'];
$trip_type   = $trip['trip_type'];
$pickup_date = $trip['pickup_date'];
$pickup_time = $trip['pickup_time'];
$return_date = $trip['return_date'];
$hours       = $trip['hours'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Available Cabs</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Roboto', sans-serif; background: #f7f9fc; margin:0; padding:0; }
        h2 { text-align: center; color: #333; margin:20px 0; }

        /* Trip header */
        .trip-header { background: #eef9ff; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #d3e7f5; flex-wrap: wrap; }
        .trip-path { font-size: 20px; font-weight: bold; color: #333; margin-bottom: 10px; }
        .trip-details { display: flex; gap: 20px; flex-wrap: wrap; }
        .trip-details div { text-align: left; }
        .trip-details span { display: block; font-size: 12px; color: #777; }
        .trip-details strong { font-size: 14px; color: #222; }
        .modify-btn { background: #fff; border: 1px solid #00aaff; color: #00aaff; padding: 8px 16px; border-radius: 20px; font-size: 14px; cursor: pointer; transition: 0.3s; }
        .modify-btn:hover { background: #00aaff; color: #fff; }

        /* Cab listing */
        .cab-list { max-width: 1000px; margin: auto; padding: 20px; display: flex; flex-direction: column; gap: 20px; }
        .cab-card { display: flex; background: #fff; border-radius: 10px; padding: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: 0.3s; align-items: center; }
        .cab-card:hover { box-shadow: 0 6px 14px rgba(0,0,0,0.15); }
        
        .cab-img { flex: 0 0 180px; margin-right: 20px; }
        .cab-img img { width: 100%; height: 120px; object-fit: cover; border-radius: 8px; }

        .cab-details { flex: 1; }
        .cab-details h3 { margin: 0 0 8px; font-size: 20px; color: #007bff; }
        .cab-details p { margin: 4px 0; font-size: 14px; color: #555; }
        .cab-features { margin-top: 8px; font-size: 13px; color: #444; }
        .cab-features li { margin-bottom: 4px; }

        .fare-box { text-align: right; min-width: 160px; }
        .fare-price { font-size: 20px; font-weight: bold; color: #e63946; margin-bottom: 8px; }
        .book-btn { padding: 10px 16px; background: #28a745; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 15px; font-weight: 600; transition: 0.3s; }
        .book-btn:hover { background: #218838; }

        @media (max-width: 768px) {
            .cab-card { flex-direction: column; align-items: flex-start; }
            .fare-box { text-align: left; margin-top: 10px; }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <!-- Trip Details -->
    <div class="trip-header">
        <div class="trip-path"><?= htmlspecialchars($from_city) ?> - <?= htmlspecialchars($to_city) ?></div>
        <div class="trip-details">
            <div><span>Trip Type</span><strong><?= htmlspecialchars($trip_type) ?></strong></div>
            <div><span>Pick up</span><strong><?= $pickup_date ? date("d-m-Y", strtotime($pickup_date)) : '' ?></strong></div>
            <div><span>Time</span><strong><?= $pickup_time ? date("h:i A", strtotime($pickup_time)) : '' ?></strong></div>
            <?php if ($trip_type === "roundtrip" && $return_date): ?>
                <div><span>Return</span><strong><?= date("d-m-Y", strtotime($return_date)) ?></strong></div>
            <?php endif; ?>
            <?php if ($trip_type === "local" && $hours): ?>
                <div><span>Hours</span><strong><?= htmlspecialchars($hours) ?> hrs</strong></div>
            <?php endif; ?>
            <div><a href="explore.php"><button class="modify-btn">Modify Booking</button></a></div>
        </div>
    </div>

    <!-- Cab Cards -->
    <h2>Available Cabs</h2>
    <div class="cab-list">
        <?php if($cabs->num_rows > 0): ?>
            <?php while($cab = $cabs->fetch_assoc()): ?>
                <div class="cab-card">
                    <div class="cab-img">
                        <?php
                            $imagePath = $cab['cab_image'] ?? '';
                            if (!empty($imagePath)) {
                                $parts = explode('/', $imagePath);
                                $folder = $parts[0];
                                $file = rawurlencode($parts[1]);
                                $imageUrl = 'admin/' . $folder . '/' . $file;
                            } else {
                                $imageUrl = 'admin/upload/default.png';
                            }
                        ?>
                        <img src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($cab['cab_type']) ?>" onerror="this.src='admin/upload/default.png'">
                    </div>
                    
                    <div class="cab-details">
                        <h3><?= htmlspecialchars($cab['cab_type']) ?> <small>(<?= htmlspecialchars($cab['cab_number']) ?>)</small></h3>
                        <p><strong>Transmission:</strong> <?= htmlspecialchars($cab['transmission'] ?? 'Manual') ?></p>
                        <p><strong>Description:</strong> <?= htmlspecialchars($cab['description']) ?></p>
                        <ul class="cab-features">
                            <li>✔ Comfortable & Clean Cab</li>
                            <li>✔ Professional Driver</li>
                            <li>✔ AC / Non-AC Options</li>
                        </ul>
                    </div>

                    <div class="fare-box">
                        <div class="fare-price">₹<?= htmlspecialchars($cab['per_km']) ?>/km</div>
                        <form method="POST" action="confirm_booking.php">
                            <input type="hidden" name="cab_id" value="<?= $cab['id'] ?>">
                            <button type="submit" class="book-btn">Book Now</button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align: center;">No cabs available at the moment.</p>
        <?php endif; ?>
    </div>
</body>
</html>

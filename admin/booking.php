<?php
include("../connection.php");

// ✅ Fetch bookings with driver and cab info
$sql = "
    SELECT b.*, 
           d.name AS driver_name,
           c.cab_type AS cab_type,
           c.cab_number AS cab_number
    FROM bookings b
    LEFT JOIN drivers d ON b.driver_id = d.id
    LEFT JOIN available_cab c ON b.cab_id = c.id
    ORDER BY b.booking_date DESC, b.time ASC
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Cab Bookings</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
    .container { width: 95%; margin: 30px auto; background: #fff; padding: 20px; border-radius: 8px; }
    h2 { text-align: center; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    table, th, td { border: 1px solid #ddd; }
    th, td { padding: 10px; text-align: left; }
    th { background: #000000fb; color: white; }
    tr:hover { background: #f1f1f1; }

    /* Status styling */
    .status-completed { color: green; font-weight: bold; }
    .status-waiting { color: orange; font-weight: bold; }
    .status-ongoing { color: blue; font-weight: bold; }
    .status-pending { color: red; font-weight: bold; }
  </style>
</head>
<body>
    <?php include "admin_sidebar.php"; ?>

<div class="container">
  <h2>🚖 All Cab Bookings</h2>

  <table>
    <tr>
      <th>Ride ID</th>
      <th>Customer</th>
      <th>Driver</th>
      <th>Trip Type</th>
      <th>Pickup</th>
      <th>Drop</th>
      <th>Date & Time</th>
      <th>Cab Type</th>
      <th>Cab Number</th>
      <th>Fare</th>
      <th>Payment</th>
      <th>Status</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td>
          <?= !empty($row['driver_name']) ? htmlspecialchars($row['driver_name']) : "<i>Not Assigned</i>" ?>
        </td>
        <td><?= htmlspecialchars($row['trip_type'] ?? 'N/A') ?></td>
        <td><?= htmlspecialchars($row['pickup']) ?></td>
        <td><?= htmlspecialchars($row['drop_location']) ?></td>
        <td><?= htmlspecialchars($row['booking_date'] . ", " . $row['time']) ?></td>
        <td><?= htmlspecialchars($row['cab_type'] ?? 'N/A') ?></td>
        <td><?= htmlspecialchars($row['cab_number'] ?? 'N/A') ?></td>
        <td><?= isset($row['fare']) ? "₹".htmlspecialchars($row['fare']) : 'Pending' ?></td>
        <td><?= isset($row['payment_method']) ? ucfirst(htmlspecialchars($row['payment_method'])) : 'Pending' ?></td>
        <td>
          <?php
            $status = strtolower($row['status'] ?? 'pending');
            $status_class = [
                'completed' => 'status-completed',
                'waiting' => 'status-waiting',
                'ongoing' => 'status-ongoing',
                'pending' => 'status-pending'
            ];
            echo "<span class='{$status_class[$status]}'>".ucfirst($status)."</span>";
          ?>
        </td>
      </tr>
    <?php } ?>
  </table>
</div>

</body>
</html>

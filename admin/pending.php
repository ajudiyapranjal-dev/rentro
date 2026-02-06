<?php
session_start();
include("connection.php");

// Ensure admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location:admin_login.php");
    exit();
}

// Fetch pending bookings
$sql = "SELECT b.id, b.name, b.phone, b.pickup, b.drop_location, b.booking_date, 
               b.booking_time, b.driving_option, b.trip_type, b.status, b.created_at, 
               c.cab_number, c.cab_type
        FROM booking b
        LEFT JOIN available_cab c ON b.cab_id = c.id
        WHERE b.status='pending'
        ORDER BY b.created_at DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Pending Bookings - Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">Pending Bookings</h1>

    <?php if($result->num_rows > 0): ?>
        <table class="w-full text-sm border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2 text-left">ID</th>
                    <th class="p-2 text-left">Customer</th>
                    <th class="p-2 text-left">Phone</th>
                    <th class="p-2 text-left">Cab</th>
                    <th class="p-2 text-left">Pickup</th>
                    <th class="p-2 text-left">Drop</th>
                    <th class="p-2 text-left">Date</th>
                    <th class="p-2 text-left">Time</th>
                    <th class="p-2 text-left">Option</th>
                    <th class="p-2 text-left">Trip Type</th>
                    <th class="p-2 text-left">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-2"><?= $row['id'] ?></td>
                    <td class="p-2"><?= htmlspecialchars($row['name']) ?></td>
                    <td class="p-2"><?= htmlspecialchars($row['phone']) ?></td>
                    <td class="p-2"><?= htmlspecialchars($row['cab_number'] . ' (' . $row['cab_type'] . ')') ?></td>
                    <td class="p-2"><?= htmlspecialchars($row['pickup']) ?></td>
                    <td class="p-2"><?= htmlspecialchars($row['drop_location']) ?></td>
                    <td class="p-2"><?= htmlspecialchars($row['booking_date']) ?></td>
                    <td class="p-2"><?= htmlspecialchars($row['booking_time']) ?></td>
                    <td class="p-2"><?= htmlspecialchars($row['driving_option']) ?></td>
                    <td class="p-2"><?= htmlspecialchars($row['trip_type']) ?></td>
                    <td class="p-2">
                        <a href="approve_booking.php?id=<?= $row['id'] ?>" class="px-2 py-1 bg-green-500 text-white rounded-md">Approve</a>
                        <a href="cancel_booking.php?id=<?= $row['id'] ?>" class="px-2 py-1 bg-red-500 text-white rounded-md">Cancel</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center text-gray-500 mt-6">No pending bookings found.</p>
    <?php endif; ?>
</div>
</body>
</html>

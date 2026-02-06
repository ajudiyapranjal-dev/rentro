<?php
require_once 'db_connection.php';

$result = $conn->query("SELECT cabs.id, cabs.name AS car_name, categories.name AS category, price 
                        FROM cabs 
                        JOIN categories ON cabs.category_id = categories.id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Cabs</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #dff60dff; }
        h2 { color: #333; }
        table { border-collapse: collapse; width: 100%; background: white; }
        th, td { padding: 12px; border: 1px solid #ccc; text-align: left; }
        th { background: #007BFF; color: white; }

        .btn {
            padding: 6px 12px;
            margin-right: 5px;
            text-decoration: none;
            color: white;
            border-radius: 4px;
            font-size: 14px;
        }

        .btn-update { background-color: #28a745; }
        .btn-update:hover { background-color: #218838; }

        .btn-delete { background-color: #dc3545; }
        .btn-delete:hover { background-color: #c82333; }
    </style>
</head>
<body>
     <?php include "admin_sidebar.php"; ?>
<h2>View All Cabs</h2>
<table>
    <tr>
        <th>Cab Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Actions</th>
    </tr>
    <?php while ($cab = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($cab['car_name']) ?></td>
            <td><?= htmlspecialchars($cab['category']) ?></td>
            <td><?= $cab['price'] ?></td>
            <td>
                <a class="btn btn-update" href="update_cab.php?id=<?= $cab['id'] ?>">Update</a>
                <a class="btn btn-delete" href="delete_cab.php?id=<?= $cab['id'] ?>" onclick="return confirm('Are you sure you want to delete this cab?')">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>
</body>
</html>

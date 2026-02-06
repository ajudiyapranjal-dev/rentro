<?php
include 'db_connect.php';

// Get cab details by ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM available_cab WHERE id=$id");
    $cab = $result->fetch_assoc();
}

// Update cab details
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $cab_number = $_POST['cab_number'];
    $cab_type = $_POST['cab_type'];
    $driver_name = $_POST['driver_name'];
    $description = $_POST['description'];
    $cab_image = $_POST['cab_image'];


    $sql = "UPDATE available_cab 
            SET cab_number='$cab_number', cab_type='$cab_type', driver_name='$driver_name',description='$description' $cab_image_sql
            WHERE id=$id";
    if ($conn->query($sql)) {
        header("Location: available_cab.php?msg=updated");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Cab</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            padding: 40px;
        }
        .form-container {
            background: white;
            padding: 25px;
            border-radius: 8px;
            width: 400px;
            margin: auto;
            box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; color: #333; }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #28a745;
            border: none;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #218838;
        }
        .back-link {
            display: block;
            margin-top: 15px;
            text-align: center;
        }
        .back-link a {
            text-decoration: none;
            color: #007bff;
        }
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Update Cab Details</h2>
    <form method="post">
        <input type="hidden" name="id" value="<?= $cab['id']; ?>">
        <input type="text" name="cab_number" value="<?= $cab['cab_number']; ?>" required>
        <input type="text" name="cab_type" value="<?= $cab['cab_type']; ?>" required>
        <input type="text" name="driver_name" value="<?= $cab['driver_name']; ?>" required>
         <td>
                    <?php if ($row['cab_image']): ?>
                        <img src="<?= $row['cab_image']; ?>" width="70" height="50" style="border-radius:6px;"><br>
                    <?php endif; ?>
                    <input type="file" name="cab_image" accept="image/*">
                </td>
                <td><textarea name="description" required><?= $row['description']; ?></textarea></td>
                <td>
                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                    <button type="submit" name="update" class="update-btn">✏ Update</button>
                    <a href="?delete=<?= $row['id']; ?>" class="delete-btn" onclick="return confirm('Delete this cab?')">🗑 Delete</a>
                </td>
        <button type="submit" name="update">Update Cab</button>
    </form>
    <div class="back-link">
        <a href="available_cab.php">⬅ Back to Available Cabs</a>
    </div>
</div>

</body>
</html>

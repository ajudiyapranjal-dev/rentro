<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ---------------- DB Connection ----------------
$conn = new mysqli("localhost", "root", "", "rentro");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);


// ---------------- DELETE CAB ----------------
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM available_cab WHERE id=$id");
    $msg = "🗑 Cab Deleted Successfully!";
}

// ---------------- UPDATE CAB ----------------
if (isset($_POST['update'])) {
    $id          = intval($_POST['id']);
    $cab_number  = $conn->real_escape_string($_POST['cab_number'] ?? '');
    $cab_name    = $conn->real_escape_string($_POST['cab_name'] ?? '');
    $description = $conn->real_escape_string($_POST['description'] ?? '');
    $per_km      = floatval($_POST['per_km'] ?? 0.00);

    $cab_image_sql = "";
    if (!empty($_FILES['cab_image']['name']) && $_FILES['cab_image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = __DIR__ . "/../uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);

        $ext = pathinfo($_FILES['cab_image']['name'], PATHINFO_EXTENSION);
        $newname = uniqid('cab_') . '.' . $ext;
        $cab_image = "uploads/" . $newname;
        move_uploaded_file($_FILES['cab_image']['tmp_name'], $target_dir . $newname);

        $cab_image_sql = ", cab_image='$cab_image'";
    }

    $sql = "UPDATE available_cab 
            SET cab_number='$cab_number', cab_type='$cab_name', description='$description', per_km='$per_km' $cab_image_sql
            WHERE id=$id";
    $msg = $conn->query($sql) ? "✏ Cab Updated Successfully!" : "❌ Error: " . $conn->error;
}

// ---------------- FETCH ALL ----------------
$result = $conn->query("SELECT * FROM available_cab ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="gu">
<head>
<meta charset="UTF-8">
<title>🚖 Available Cabs (Admin)</title>
<style>
body { font-family: Arial, sans-serif; background: #f9f9f9; margin:0; }
.main-content { padding: 20px; }
h2 { text-align:center; color:#007bff; }
.msg { padding:10px; border-radius:6px; margin:15px auto; width:70%; text-align:center; }
.success { background:#d4edda; color:#155724; }
.error { background:#f8d7da; color:#721c24; }
table {
    width: 50%; /* table width */
    margin: 50px 50px auto; /* centers horizontally and adds vertical spacing */
    border-collapse: collapse; /* removes double borders */
    background: white;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    font-family: Arial, sans-serif;
    text-align: center;
}

/* Table header */
th {
    background-color: #007bff;
    color: white;
    padding: 12px;
}

/* Table cells */
td {
    padding: 1px;
    border: 1px solid #ddd;
}

/* Zebra striping */
tr:nth-child(even) {
    background-color: #f8f9fa;
}

/* Hover effect */
tr:hover {
    background-color: #eaf3ff;
}

/* Optional: make images inside table look nice */
td img {
    max-width: 80px;
    border-radius: 6px;
}

input, textarea { width:95%; padding:6px; margin:4px 0; border:1px solid #ccc; border-radius:4px; }
button, .delete-btn { padding:6px 12px; border:none; border-radius:6px; cursor:pointer; text-decoration:none; }
button { background:#28a745; color:white; }
button:hover { background:#218838; }
.update-btn { background:#007bff; color:white; }
.update-btn:hover { background:#0056b3; }
.delete-btn { background:#dc3545; color:white; }
.delete-btn:hover { background:#b02a37; }
img { border-radius:6px; margin-top:4px; }
</style>
</head>
<body>

<?php include 'admin_sidebar.php'; ?>



<h2>🚖 Available Cabs</h2>
<!-- Existing Cabs Table -->
<table>
<tr>
<th>ID</th>
<th>Cab Number</th>
<th>Cab Name</th>
<th>Per Km</th>
<th>Image</th>
<th>Description</th>
<th>Actions</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
<form method="post" enctype="multipart/form-data">
<td><?= (int)$row['id'] ?></td>
<td><input type="text" name="cab_number" value="<?= htmlspecialchars($row['cab_number']) ?>" required></td>
<td><input type="text" name="cab_name" value="<?= htmlspecialchars($row['cab_type']) ?>" required></td>
<td><input type="number" name="per_km" value="<?= htmlspecialchars($row['per_km']) ?>" step="0.01" required></td>
<td>
<?php if(!empty($row['cab_image'])): ?>
<img src="<?= htmlspecialchars($row['cab_image']) ?>" width="80" height="60"><br>
<?php endif; ?>
<input type="file" name="cab_image" accept="image/*">
</td>
<td><textarea name="description" required><?= htmlspecialchars($row['description']) ?></textarea></td>
<td>
<input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
<button type="submit" name="update" class="update-btn">✏ Update</button>
<a href="?delete=<?= (int)$row['id'] ?>" class="delete-btn" onclick="return confirm('Delete this cab?')">🗑 Delete</a>
</td>
</form>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>

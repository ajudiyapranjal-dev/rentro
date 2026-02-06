<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ---------------- DB Connection ----------------
$conn = new mysqli("localhost", "root", "", "rentro");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// ---------------- ADD CAB ----------------
$msg = "";
if (isset($_POST['add'])) {
    $cab_number  = $conn->real_escape_string($_POST['cab_number'] ?? '');
    $cab_name    = $conn->real_escape_string($_POST['cab_name'] ?? '');
    $description = $conn->real_escape_string($_POST['description'] ?? '');
    $per_km      = floatval($_POST['per_km'] ?? 0.00);
    $gear_type   = $conn->real_escape_string($_POST['gear_type'] ?? 'Manual'); // NEW FIELD

    $cab_image = "";
    if (!empty($_FILES['cab_image']['name'])) {
        $target_dir = __DIR__ . "/upload/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);

        $file_name = time() . "_" . basename($_FILES["cab_image"]["name"]);
        $cab_image = "upload/" . $file_name;
        move_uploaded_file($_FILES['cab_image']['tmp_name'], $target_dir . $file_name);
    }

    $sql = "INSERT INTO available_cab (cab_number, cab_type, cab_image, description, per_km, gear_type) 
            VALUES ('$cab_number', '$cab_name', '$cab_image', '$description', '$per_km', '$gear_type')";
    $msg = $conn->query($sql) ? "✅ Cab Added Successfully!" : "❌ Error: " . $conn->error;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add New Cab</title>
<style>
body { font-family: Arial, sans-serif; background: #f9f9f9; padding: 20px; }
.container { max-width: 500px; margin: auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow:0 4px 8px rgba(0,0,0,0.1); }
input, textarea, select, button { width: 100%; padding: 10px; margin: 8px 0; border-radius:6px; border:1px solid #ccc; }
button { background: #28a745; color: white; border:none; cursor:pointer; }
button:hover { background: #218838; }
.msg { padding:10px; border-radius:6px; margin-bottom:15px; text-align:center; }
.success { background:#d4edda; color:#155724; }
.error { background:#f8d7da; color:#721c24; }
</style>
</head>
<body>

<?php include 'admin_sidebar.php';?>
<div class="container">
<h2>➕ Add New Cab</h2>
<?php if($msg != ""): 
    $class = strpos($msg,"✅")!==false ? "success" : "error";
    echo "<p class='msg $class'>".htmlspecialchars($msg)."</p>";
endif; ?>
<form method="post" enctype="multipart/form-data">
    <label>Cab Number</label>
    <input type="text" name="cab_number" required>

    <label>Cab Name</label>
    <input type="text" name="cab_name" required>

    <label>Per Km</label>
    <input type="number" name="per_km" step="0.01" required>

    <label>Cab Image</label>
    <input type="file" name="cab_image" accept="image/*" required>

    <label>Gear Type</label>
    <select name="gear_type" required>
        <option value="Manual">Manual</option>
        <option value="Automatic">Automatic</option>
    </select>

    <label>Description</label>
    <textarea name="description" required></textarea>

    <button type="submit" name="add">➕ Add Cab</button>
</form>
</div>
</body>
</html>

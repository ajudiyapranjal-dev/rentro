<?php
$conn = new mysqli("localhost", "root", "", "rentro);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if (!isset($_GET['id'])) {
    die("Invalid request.");
}

$id = intval($_GET['id']);
$message = "";

// Fetch category
$result = $conn->query("SELECT * FROM cab_categorie WHERE id = $id");
if ($result->num_rows == 0) {
    die("Category not found.");
}
$category = $result->fetch_assoc();

// Update category
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['category_name']);
    $desc = $conn->real_escape_string($_POST['description']);

    $conn->query("UPDATE cab_categorie SET category_name='$name', description='$desc' WHERE id=$id");
    $message = "Category updated successfully!";
    header("Location: view_categories.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Category</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="p-4">
<h2>Edit Category</h2>
<?php if ($message): ?>
    <div class="alert alert-success"><?= $message ?></div>
<?php endif; ?>
<form method="POST">
    <div class="form-group">
        <label>Category Name</label>
        <input type="text" name="category_name" value="<?= htmlspecialchars($category['category_name']) ?>" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Description</label>
        <textarea name="description" class="form-control" required><?= htmlspecialchars($category['description']) ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="view_categories.php" class="btn btn-secondary">Cancel</a>
</form>
</body>
</html>

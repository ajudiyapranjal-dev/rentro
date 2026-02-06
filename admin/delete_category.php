<?php
$conn = new mysqli("localhost", "root", "", "rentro");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if (!isset($_GET['id'])) {
    die("Invalid request.");
}

$id = intval($_GET['id']);

// Delete category
$conn->query("DELETE FROM cab_categorie WHERE id = $id");

header("Location: view_categories.php");
exit;
?>


<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once 'db_connection.php'; // Your DB connection file

// Check if 'id' is present in GET request
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // sanitize input

    // Prepare and execute the DELETE query
    $stmt = $conn->prepare("DELETE FROM booking WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();

        // Redirect to view page after successful deletion
        header("Location: view_cabs.php?msg=Cab+Deleted+Successfully");
        exit();
    } else {
        echo "Error deleting cab: " . $stmt->error;
    }
} else {
    echo "Invalid request. No cab ID provided.";
}
?>

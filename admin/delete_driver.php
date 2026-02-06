<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "rentro");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Validate driver id
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Driver ID not provided.");
}

$id = intval($_GET['id']);

// Fetch driver details (for confirmation box)
$stmt = $conn->prepare("SELECT * FROM drivers WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Driver not found.");
}

$driver = $result->fetch_assoc();

// Handle delete when form submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $del = $conn->prepare("DELETE FROM drivers WHERE id = ?");
    $del->bind_param("i", $id);

    if ($del->execute()) {
        header("Location: Driver.php?msg=deleted");
        exit;
    } else {
        echo "Error: " . $del->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Driver</title>
    <!-- Bootstrap & Animate.css -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body {
            background: linear-gradient(120deg, #ffe6e6, #fffafa);
        }
        .confirm-box {
            margin-top: 60px;
            padding: 30px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            animation: fadeInDown 0.8s;
        }
        @keyframes fadeInDown {
            0% { opacity: 0; transform: translateY(-20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
<?php include "admin_sidebar.php"; ?>

<div class="container">
    <div class="confirm-box mx-auto mt-5 animate__animated animate__fadeInDown" style="max-width: 500px;">
        <h4 class="text-danger text-center mb-4">Confirm Deletion</h4>
        <p class="text-center">
            Are you sure you want to delete <strong><?= htmlspecialchars($driver['name']) ?></strong>?
        </p>
        <form method="POST" class="text-center">
            <button type="submit" class="btn btn-danger">
                🗑️ Delete
            </button>
            <a href="Driver.php" class="btn btn-secondary ml-2">
                Cancel
            </a>
        </form>
    </div>
</div>
</body>
</html>

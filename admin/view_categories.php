<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "rentro");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Create table if not exists
$createTable = "
CREATE TABLE IF NOT EXISTS cab_categorie (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL
)";
$conn->query($createTable);

// Insert sample data if table is empty
$checkData = $conn->query("SELECT COUNT(*) as total FROM cab_categorie");
if ($checkData) {
    $row = $checkData->fetch_assoc();
    if ($row['total'] == 0) {
        $conn->query("INSERT INTO cab_categorie (category_name, description) VALUES
            ('Bike', 'Two-wheeler for solo rides'),
            ('Mini', 'Mini car for short city trips'),
            ('Electric bike', 'Battery-powered bikes with eco-friendly performance. Low noise and minimal maintenance.'),
            ('SUV', 'Large SUV for family trips'),
            ('Sedan', 'Comfortable sedan for long distance travel'),
            ('Auto', 'Auto-rickshaw for short distances')
        ");
    }
}

// Fetch categories
$query = "SELECT * FROM cab_categorie";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Cab Categories - Admin Panel</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      background: linear-gradient(135deg, #fcffffff);
      color: white;
      min-height: 100vh;
    }
    .category-card {
      background: rgba(0, 0, 0, 0.05);
      border-radius: 15px;
      padding: 20px;
      margin-bottom: 20px;
      transition: transform 0.3s ease-in-out;
      border: 1px solid rgba(255,255,255,0.2);
    }
    .category-card:hover {
      transform: scale(1.03);
      background-color: rgba(255, 255, 255, 0.1);
    }
    .category-icon {
      font-size: 24px;
      color: #ffc107;
      margin-right: 10px;
    }
    h2 {
      text-align: center;
      margin: 40px 0;
    }
  </style>
</head>
<body>
<?php include "admin_sidebar.php"; ?>

<div class="container">
    <h2><i class="fas fa-folder-open"></i> View Cab Categories</h2>
    <div class="row">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-4">
                    <div class="category-card">
                        <h5><i class="fas fa-car category-icon"></i><?= htmlspecialchars($row['category_name']) ?></h5>
                        <p><?= htmlspecialchars($row['description']) ?></p>
                        <a href="edit_category.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>
                        <a href="delete_category.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this category?');"><i class="fas fa-trash"></i> Delete</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <p>No categories available.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>

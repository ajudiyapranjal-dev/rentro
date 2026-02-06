<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "rentro");
if ($conn->connect_error) {
    die("DB Connection Failed: " . $conn->connect_error);
}

// Add User
if (isset($_POST['add_user'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO system_users (name, email, role, password) VALUES (?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $email, $role, $password);
    $stmt->execute();
    echo "<script>alert('User Added Successfully!');</script>";
}

// Delete User
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM system_users WHERE id=$id");
    echo "<script>alert('User Deleted!');</script>";
}

// Fetch Users
$result = $conn->query("SELECT * FROM system_users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>System Users - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { font-family: Arial; background: #f4f4f4; }
        .container { width: 80%; margin: auto; background: white; padding: 20px; box-shadow: 0 0 10px gray; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid gray; padding: 10px; text-align: center; }
        th { background: #333; color: white; }
        form { margin-top: 20px; }
        input, select { padding: 8px; margin: 5px; width: 95%; }
        button { background: green; color: white; padding: 8px 12px; border: none; cursor: pointer; }
        button:hover { background: darkgreen; }
        a.delete-btn { color: red; text-decoration: none; }
    </style>
</head>
<body>
    <?php include 'admin_sidebar.php'; ?>
    <div class="container">
        <h1><i class="fas fa-users"></i> System Users (Admin)</h1>

        <!-- Add User Form -->
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <select name="role">
                <option value="admin">Admin</option>
                <option value="staff">Staff</option>
            </select>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="add_user"><i class="fas fa-plus"></i> Add User</button>
        </form>

        <!-- Users Table -->
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td><?= ucfirst($row['role']) ?></td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <a class="delete-btn" href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this user?')">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>

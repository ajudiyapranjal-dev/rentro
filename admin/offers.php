<?php
$conn = new mysqli("localhost", "root", "", "rentro");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// ✅ Initialize messages
$edit_offer = null;   // clear edit form
$_POST = [];          // clear input values


// ✅ Save Offer (Insert / Update)
if (isset($_POST['save_offer'])) {
    $id = (int) ($_POST['offer_id'] ?? 0);
    $title = trim($_POST['title']);
    $desc = trim($_POST['description']);
    $discount = (int) $_POST['discount'];

    if ($title == "" || $desc == "") {
        $error = "Please enter both title and description.";
    } else {
        if ($id > 0) {
            // Update
            $sql = "UPDATE offers SET title=?, description=?, discount_percent=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssii", $title, $desc, $discount, $id);
            if ($stmt->execute()) {
    $message = "✅ Offer updated successfully!";
    $edit_offer = null; // clear edit
    $_POST = [];        // clear form
} else {
    $error = "❌ Error updating offer.";
}

        } else {
            // Insert
            $sql = "INSERT INTO offers (title, description, discount_percent) VALUES (?,?,?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssi", $title, $desc, $discount);
            if ($stmt->execute()) {
    $message = "✅ New offer added successfully!";
    $edit_offer = null; // clear edit
    $_POST = [];        // clear form
} else {
    $error = "❌ Error adding offer.";
}

        }
    }
}

// ✅ Delete Offer
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    if ($conn->query("DELETE FROM offers WHERE id=$id")) {
        $message = "🗑 Offer deleted successfully!";
    } else {
        $error = "❌ Error deleting offer.";
    }
}

// ✅ Fetch Offer for Editing
$edit_offer = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $res = $conn->query("SELECT * FROM offers WHERE id=$id");
    $edit_offer = $res->fetch_assoc();
}

// ✅ Fetch All Offers
$offers = $conn->query("SELECT * FROM offers ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Offers Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin:20px; background:#f9f9f9; }
        h2, h3 { color:#333; }
        form { background:#fff; padding:20px; border-radius:8px; box-shadow:0 0 5px rgba(0,0,0,0.1); width:400px; }
        input, textarea, button { width:100%; padding:8px; margin:5px 0; border:1px solid #ccc; border-radius:4px; }
        button { background:#28a745; color:#fff; font-weight:bold; cursor:pointer; }
        button:hover { background:#218838; }
        table { border-collapse: collapse; width: 100%; margin-top:20px; background:#fff; box-shadow:0 0 5px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #f2f2f2; }
        a { text-decoration:none; margin:0 5px; }
        .edit-link { color: #007bff; font-weight:bold; }
        .delete-link { color: red; font-weight:bold; }
        .success { color: green; font-weight: bold; margin:10px 0; }
        .error { color: red; font-weight: bold; margin:10px 0; }
    </style>
</head>
<body>
    <h2>🚖 Manage Offers</h2>

    <?php if (!empty($message)) { ?>
        <p class="success"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>
    <?php if (!empty($error)) { ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>

    <!-- ✅ Offer Form -->
     <h3><?php echo !empty($edit_offer) ? "✏ Edit Offer" : "➕ Add New Offer"; ?></h3>
    <form method="post">
        <input type="hidden" name="offer_id" value="<?php echo $edit_offer['id'] ?? 0; ?>">

        <label>Offer Title:</label>
        <input type="text" name="title" required value="<?php echo $edit_offer['title'] ?? ''; ?>">

        <label>Description:</label>
        <textarea name="description" rows="3" required><?php echo $edit_offer['description'] ?? ''; ?></textarea>

        <label>Discount (%):</label>
        <input type="number" name="discount" min="0" max="100" value="<?php echo $edit_offer['discount_percent'] ?? 0; ?>">

        <button type="submit" name="save_offer">💾 <?php echo $edit_offer ? "Update Offer" : "Save Offer"; ?></button>
        <?php if (!empty($edit_offer)) { ?>
     <button type="button" onclick="window.location.href='offers.php'">❌ Cancel Edit</button>
    <?php } else { ?>
        <button type="submit" name="save_offer">➕ Add Offer</button>
    <?php } ?>

    </form>


    <!-- ✅ Offers Table -->
    <h3>📋 All Offers</h3>
    <table>
        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Discount</th>
            <th>Action</th>
        </tr>
        <?php if ($offers->num_rows > 0) {
            while ($row = $offers->fetch_assoc()) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td><?php echo htmlspecialchars($row['description']); ?></td>
                <td><?php echo (int)$row['discount_percent']; ?>%</td>
                <td>
                    <a class="edit-link" href="?edit=<?php echo $row['id']; ?>">✏ Edit</a> | 
                    <a class="delete-link" href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this offer?');">🗑 Delete</a>
                </td>
            </tr>
        <?php } } else { ?>
            <tr><td colspan="4">No offers available.</td></tr>
        <?php } ?>
    </table>
</body>
</html>

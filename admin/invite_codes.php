<?php
$conn = new mysqli("localhost", "root", "", "rentro");
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

$message = $error = "";
$edit_code = null;

// ✅ Add or Update Invite Code
if (isset($_POST['save_code'])) {
    $id = (int) ($_POST['id'] ?? 0);
    $code = strtoupper(trim($_POST['code']));
    $rate = (float) $_POST['rate'];
    $desc = trim($_POST['description']);

    if ($code == "" || $rate <= 0) {
        $error = "⚠ Please enter valid code and rate!";
    } else {
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE invite_codes SET code=?, rate=?, description=? WHERE id=?");
            $stmt->bind_param("sdsi", $code, $rate, $desc, $id);
            if ($stmt->execute()) $message = "✅ Invite Code updated successfully!";
            else $error = "❌ Error updating code!";
        } else {
            $stmt = $conn->prepare("INSERT INTO invite_codes (code, rate, description) VALUES (?,?,?)");
            $stmt->bind_param("sds", $code, $rate, $desc);
            if ($stmt->execute()) $message = "🎉 New Invite Code added!";
            else $error = "❌ Error adding code (maybe duplicate).";
        }
    }
}

// ✅ Delete Code
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $conn->query("DELETE FROM invite_codes WHERE id=$id");
    $message = "🗑 Invite Code deleted!";
}

// ✅ Fetch for Editing
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $res = $conn->query("SELECT * FROM invite_codes WHERE id=$id");
    $edit_code = $res->fetch_assoc();
}
if (isset($_POST['cancel_edit'])) {
    $edit_code = null;
    $message = "❎ Edit Cancelled.";
}

// ✅ Fetch All Codes
$codes = $conn->query("SELECT * FROM invite_codes ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Invite Codes</title>
    <style>
        body { font-family: "Segoe UI", sans-serif; background:#181818; color:#eee; margin:20px; }
        h2 { color:#ffcc00; text-shadow: 0 0 10px #ffcc00; animation: glow 2s infinite alternate; }
        @keyframes glow { from {text-shadow:0 0 5px #ffcc00;} to {text-shadow:0 0 20px #ff6600;} }
        .msg { margin:15px 0; padding:12px; border-radius:6px; animation: fadeSlide 0.5s ease-out; }
        .success { background:#2d662d; color:#aaffaa; }
        .error { background:#662d2d; color:#ffaaaa; }
        .card { background:#242424; padding:20px; border-radius:15px; box-shadow:0 6px 18px rgba(0, 0, 0, 1); animation: scaleIn 0.6s ease-in; }
        table { border-collapse: collapse; width:100%; margin-top:20px; background:#202020; border-radius:10px; overflow:hidden; animation: fadeSlide 0.8s ease-in; }
        th, td { padding:12px; border-bottom:1px solid #f0e6e6ff; text-align:center; }
        th { background:#333; color:#ffcc00; }
        tr:hover { background:#2a2a2a; transform:scale(1.01); transition:0.2s; }
        input, textarea { width:100%; padding:10px; border-radius:8px; border:none; background:#333; color:#fff; margin-bottom:12px; }
        button { background: linear-gradient(45deg,#ff6600,#ff3300); border:none; color:#fff; padding:12px 20px; border-radius:8px; cursor:pointer; font-weight:bold; transition:0.3s; }
        button:hover { transform:scale(1.05); background: linear-gradient(45deg,#ff3300,#ff6600); }
        .actions a { color:#00ccff; margin:0 5px; text-decoration:none; font-weight:bold; transition:0.3s; }
        .actions a:hover { color:#ff6600; transform:scale(1.2); }
        @keyframes fadeSlide { from {opacity:0; transform:translateY(20px);} to {opacity:1; transform:translateY(0);} }
        @keyframes scaleIn { from {transform:scale(0.9); opacity:0;} to {transform:scale(1); opacity:1;} }
    </style>
</head>
<body>
    <h2>🎟 Manage Invite Codes</h2>

    <?php if ($message) echo "<p class='msg success'>$message</p>"; ?>
    <?php if ($error) echo "<p class='msg error'>$error</p>"; ?>

    <div class="card">
        <form method="post">
            <input type="hidden" name="id" value="<?php echo $edit_code['id'] ?? 0; ?>">
            <label>Invite Code:</label>
            <input type="text" name="code" required value="<?php echo $edit_code['code'] ?? ''; ?>">
            <label>Rate (₹ or %):</label>
            <input type="number" step="0.01" name="rate" required value="<?php echo $edit_code['rate'] ?? ''; ?>">
            <label>Description:</label>
            <textarea name="description" rows="2"><?php echo $edit_code['description'] ?? ''; ?></textarea>
            
            <button type="submit" name="save_code">💾 <?php echo $edit_code ? "Update Code" : "Save Code"; ?></button>
            <button type="submit" name="cancel_edit" class="cancel">❎ Cancel</button>
           
        </form>
    </div>

    <h3 style="margin-top:25px;">📋 All Invite Codes</h3>
    <table>
        <tr>
            <th>Code</th>
            <th>Rate</th>
            <th>Description</th>
            <th>Created</th>
            <th>Action</th>
        </tr>
        <?php if ($codes->num_rows > 0) {
            while ($row = $codes->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['code']; ?></td>
                <td><?php echo $row['rate']; ?></td>
                <td><?php echo $row['description']; ?></td>
                <td><?php echo $row['created_at']; ?></td>
                <td class="actions">
                    <a href="?edit=<?php echo $row['id']; ?>">✏ Edit</a> | 
                    <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this code?');">🗑 Delete</a>
                </td>
            </tr>
        <?php } } else { ?>
            <tr><td colspan="5">No Invite Codes Found</td></tr>
        <?php } ?>
    </table>
</body>
</html>
<?php
// db_connect.php include
$conn = new mysqli("localhost", "root", "", "rentro");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Update payment status
if (isset($_POST['update_payment'])) {
    $booking_id = $_POST['booking_id'];
    $payment_status = $_POST['payment_status'];
    $payment_method = $_POST['payment_method'];
    $transaction_id = $_POST['transaction_id'];

    $sql = "UPDATE book 
            SET payment_status=?, payment_method=?, transaction_id=? 
            WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $payment_status, $payment_method, $transaction_id, $booking_id);

    if ($stmt->execute()) {
        $message = "Payment updated successfully ✅";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Payment Management</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background: #333; color: white; }
        .success { color: green; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Admin - Manage Payments</h2>
    <?php if(isset($message)) echo "<p class='success'>$message</p>"; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Client</th>
            <th>Cab</th>
            <th>Fare</th>
            <th>Status</th>
            <th>Payment Status</th>
            <th>Payment Method</th>
            <th>Transaction ID</th>
            <th>Action</th>
        </tr>

        <?php
        $sql = "SELECT b.id, c.name AS client, d.cab_number AS cab, b.fare, b.status, 
       b.payment_status, b.payment_method, b.transaction_id
        FROM book b
        JOIN clients c ON b.client_id=c.id
        JOIN cabs d ON b.cab_id=d.id
        ORDER BY b.id DESC";
        $result = $conn->query($sql);

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['client']}</td>
                <td>{$row['cab']}</td>
                <td>{$row['fare']}</td>
                <td>{$row['status']}</td>
                <td>{$row['payment_status']}</td>
                <td>{$row['payment_method']}</td>
                <td>{$row['transaction_id']}</td>
                <td>
                    <form method='POST'>
                        <input type='hidden' name='booking_id' value='{$row['id']}'>
                        <select name='payment_status'>
                            <option value='pending' " . ($row['payment_status']=='pending'?'selected':'') . ">Pending</option>
                            <option value='paid' " . ($row['payment_status']=='paid'?'selected':'') . ">Paid</option>
                        </select>
                        <select name='payment_method'>
                            <option value='Cash' " . ($row['payment_method']=='Cash'?'selected':'') . ">Cash</option>
                            <option value='UPI' " . ($row['payment_method']=='UPI'?'selected':'') . ">UPI</option>
                            <option value='Card' " . ($row['payment_method']=='Card'?'selected':'') . ">Card</option>
                            <option value='Wallet' " . ($row['payment_method']=='Wallet'?'selected':'') . ">Wallet</option>
                        </select>
                        <input type='text' name='transaction_id' placeholder='Txn ID' value='{$row['transaction_id']}'>
                        <button type='submit' name='update_payment'>Update</button>
                    </form>
                </td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>

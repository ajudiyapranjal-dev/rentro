<?php
session_start();
include("connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'] ?? null;

// Get selected cab
$cab_id = $_POST['cab_id'] ?? null;
$cab = null;
if ($cab_id) {
    $result = $conn->query("SELECT * FROM available_cab WHERE id='$cab_id'");
    $cab = $result->fetch_assoc();
}

// Fetch trip info from session
$trip = $_SESSION['trip'] ?? null;

$trip_type   = $trip['trip_type'] ?? 'Not selected';
$from_city   = $trip['from_city'] ?? '';
$to_city     = $trip['to_city'] ?? '';
$pickup_date = $trip['pickup_date'] ?? '';
$pickup_time = $trip['pickup_time'] ?? '';
$return_date = $trip['return_date'] ?? '';
$hours       = $trip['hours'] ?? '';

$errorMsg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $driving_option = $_POST['driving_option'] ?? '';
    $payment_method = $_POST['payment_method'] ?? '';

    // Server-side validation
    if (!preg_match("/^[a-zA-Z\s]{3,50}$/", $name)) {
        $errorMsg = "Invalid name. Only letters and spaces allowed.";
    } elseif (!preg_match("/^\d{10}$/", $phone)) {
        $errorMsg = "Invalid phone number. Must be 10 digits.";
    } elseif (!in_array($driving_option, ['self_drive','with_driver'])) {
        $errorMsg = "Select a valid driving option.";
    } elseif (!in_array($payment_method, ['Cash','UPI','Card'])) {
        $errorMsg = "Select a valid payment method.";
    }

    // UPI validation
    if ($payment_method === 'UPI') {
        $upi_id = trim($_POST['upi_id'] ?? '');
        if (!preg_match("/^[\w.-]+@[\w]{3,}$/", $upi_id)) $errorMsg = "Invalid UPI ID.";
    }

    // Card payment validation
    if ($payment_method === 'Card') {
        $card_name   = trim($_POST['card_name'] ?? '');
        $card_number = str_replace(" ","", $_POST['card_number'] ?? '');
        $expiry      = trim($_POST['expiry'] ?? '');
        $cvv         = trim($_POST['cvv'] ?? '');

        if (!preg_match("/^[a-zA-Z\s]{3,50}$/", $card_name)) $errorMsg = "Invalid cardholder name.";
        elseif (!preg_match("/^\d{16}$/", $card_number)) $errorMsg = "Invalid card number.";
        elseif (!preg_match("/^(0[1-9]|1[0-2])\/\d{2}$/", $expiry)) $errorMsg = "Invalid expiry date (MM/YY).";
        elseif (!preg_match("/^\d{3,4}$/", $cvv)) $errorMsg = "Invalid CVV.";
    }

    // If no errors, insert booking
    if ($errorMsg === "") {
        $stmt = $conn->prepare("INSERT INTO bookings 
            (user_id, cab_id, trip_type, pickup, drop_location, booking_date, time, hours, driving_option, payment_method, status) 
            VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        $status = "confirmed";
        $pickup_date_val = $pickup_date ?: date("Y-m-d");
        $pickup_time_val = $pickup_time ?: date("H:i:s");
        $stmt->bind_param("iissssissss",
            $user_id, $cab['id'], $trip_type, $from_city, $to_city, $pickup_date_val, $pickup_time_val, $hours, $driving_option, $payment_method, $status
        );
        $stmt->execute();
        $booking_id = $stmt->insert_id;
        header("Location: booking_success.php?id=".$booking_id);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Confirm Booking</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
body { font-family:'Roboto',sans-serif; background:#f4f7fb; margin:0; padding:0; }
.container { max-width:1200px; margin:40px auto; display:flex; gap:30px; flex-wrap:wrap; }
.section { flex:1 1 500px; background:#fff; padding:30px; border-radius:12px; box-shadow:0 10px 25px rgba(0,0,0,0.1); }
h2 { text-align:center; color:#007BFF; margin-bottom:25px; }
.trip-info, .cab-info, .payment-info { background:#eef9ff; padding:20px 25px; border-radius:10px; margin-bottom:25px; }
.trip-info h3, .cab-info h3, .payment-info h3 { color:#007BFF; margin-bottom:15px; }
.trip-info p, .cab-info p, .payment-info p { color:#333; margin:6px 0; }
form label { display:block; margin:15px 0 5px; font-weight:500; }
form input, form select, form button { width:100%; padding:12px; border-radius:8px; border:1px solid #ccc; margin-bottom:12px; font-size:1em; transition:0.3s; }
form input:focus, form select:focus { border-color:#007BFF; box-shadow:0 0 8px rgba(0,123,255,0.2); outline:none; }
form button { background:#007BFF; color:#fff; font-size:1.1em; border:none; cursor:pointer; transition:0.3s; }
form button:hover { background:#0056b3; }
.error-msg { color:red; font-weight:600; margin-bottom:15px; }
.payment-selector button { display:inline-block; padding:12px 20px; margin:8px 5px; border-radius:8px; border:1px solid #ccc; background:#f0f0f0; cursor:pointer; transition:0.3s; }
.payment-selector button.active { background:#0056b3; color:#fff; border-color:#004080; }
.payment-form { display:none; padding:15px; background:#eef9ff; border-radius:10px; }
@media(max-width:1100px){ .container{ flex-direction:column; } }
</style>
</head>
<body>
<?php include "navbar.php"; ?>

<div class="container">
    <!-- Left Section -->
    <div class="section">
        <h2>Trip Summary</h2>
        <div class="trip-info">
            <h3>Trip Details</h3>
            <p><strong>Trip Type:</strong> <?= htmlspecialchars($trip_type) ?></p>
            <p><strong>From:</strong> <?= htmlspecialchars($from_city) ?></p>
            <p><strong>To:</strong> <?= htmlspecialchars($to_city) ?></p>
            <p><strong>Pickup Date:</strong> <?= $pickup_date ? date("d-m-Y", strtotime($pickup_date)) : '' ?></p>
            <p><strong>Pickup Time:</strong> <?= $pickup_time ? date("h:i A", strtotime($pickup_time)) : '' ?></p>
            <?php if($trip_type==='roundtrip' && $return_date): ?>
                <p><strong>Return Date:</strong> <?= date("d-m-Y", strtotime($return_date)) ?></p>
            <?php endif; ?>
            <?php if($trip_type==='local' && $hours): ?>
                <p><strong>Hours:</strong> <?= htmlspecialchars($hours) ?> hrs</p>
            <?php endif; ?>
        </div>
        <div class="cab-info">
            <h3>Cab Details</h3>
            <p><strong>Cab:</strong> <?= htmlspecialchars($cab['cab_type']) ?> (<?= htmlspecialchars($cab['cab_number']) ?>)</p>
            <p><strong>Rate:</strong> ₹<?= htmlspecialchars($cab['per_km']) ?>/km</p>
        </div>
    </div>

    <!-- Right Section -->
    <div class="section">
        <h2>Confirm Your Booking</h2>
        <?php if($errorMsg): ?>
            <div class="error-msg"><?= $errorMsg ?></div>
        <?php endif; ?>
        <form method="POST" id="bookingForm" enctype="multipart/form-data">
            <label>Name</label>
            <input type="text" name="name" required placeholder="Enter your name">

            <label>Phone</label>
            <input type="tel" name="phone" required placeholder="Enter 10-digit phone">

            <label>Driving Option</label>
            <select name="driving_option" required>
                <option value="" disabled selected>Select driving option</option>
                <option value="self_drive">Self Drive</option>
                <option value="with_driver">With Driver</option>
            </select>

            <!-- Payment Selector -->
            <div class="payment-info">
                <h3>Select Payment Method</h3>
                <div class="payment-selector">
                    <button type="button" id="btn-cash">Cash</button>
                    <button type="button" id="btn-upi">UPI</button>
                    <button type="button" id="btn-card">Card</button>
                </div>

                <div id="payment-cash" class="payment-form">
                    <p>You will pay directly to the driver at pickup.</p>
                    <p>Amount: ₹<?= number_format($cab['per_km'],2) ?></p>
                    <input type="hidden" name="payment_method" value="Cash">
                </div>

                <div id="payment-upi" class="payment-form">
                    <label>Enter UPI ID</label>
                    <input type="text" name="upi_id" placeholder="example@upi">
                    <input type="hidden" name="payment_method" value="UPI">
                </div>

                <div id="payment-card" class="payment-form">
                    <label>Cardholder Name</label>
                    <input type="text" name="card_name" placeholder="John Doe">
                    <label>Card Number</label>
                    <input type="text" name="card_number" maxlength="19" placeholder="1234 5678 9012 3456">
                    <label>Expiry (MM/YY)</label>
                    <input type="text" name="expiry" maxlength="5" placeholder="MM/YY">
                    <label>CVV</label>
                    <input type="password" name="cvv" maxlength="4" placeholder="123">
                    <input type="hidden" name="payment_method" value="Card">
                </div>
            </div>

            <button type="submit">Confirm Booking</button>
        </form>
    </div>
</div>

<script>
const btnCash = document.getElementById('btn-cash');
const btnUPI = document.getElementById('btn-upi');
const btnCard = document.getElementById('btn-card');
const cashForm = document.getElementById('payment-cash');
const upiForm = document.getElementById('payment-upi');
const cardForm = document.getElementById('payment-card');

btnCash.addEventListener('click', function(){
    cashForm.style.display='block'; upiForm.style.display='none'; cardForm.style.display='none';
    btnCash.classList.add('active'); btnUPI.classList.remove('active'); btnCard.classList.remove('active');
});
btnUPI.addEventListener('click', function(){
    cashForm.style.display='none'; upiForm.style.display='block'; cardForm.style.display='none';
    btnUPI.classList.add('active'); btnCash.classList.remove('active'); btnCard.classList.remove('active');
});
btnCard.addEventListener('click', function(){
    cashForm.style.display='none'; upiForm.style.display='none'; cardForm.style.display='block';
    btnCard.classList.add('active'); btnCash.classList.remove('active'); btnUPI.classList.remove('active');
});

// Client-side validation
document.getElementById("bookingForm").addEventListener("submit", function(e){
    let valid = true;
    const name = this.name.value.trim();
    const phone = this.phone.value.trim();
    if(!/^[a-zA-Z\s]{3,50}$/.test(name)){ alert("Invalid Name"); valid=false; }
    if(!/^\d{10}$/.test(phone)){ alert("Invalid Phone"); valid=false; }

    if(upiForm.style.display==='block'){
        const upi_id = this.upi_id.value.trim();
        if(!/^[\w.-]+@[\w]{3,}$/.test(upi_id)){ alert("Invalid UPI ID"); valid=false; }
    }

    if(cardForm.style.display==='block'){
        const card_name = this.card_name.value.trim();
        const card_number = this.card_number.value.replace(/\s+/g,'');
        const expiry = this.expiry.value.trim();
        const cvv = this.cvv.value.trim();
        if(!/^[a-zA-Z\s]{3,50}$/.test(card_name)){ alert("Invalid Card Name"); valid=false; }
        if(!/^\d{16}$/.test(card_number)){ alert("Invalid Card Number"); valid=false; }
        if(!/^(0[1-9]|1[0-2])\/\d{2}$/.test(expiry)){ alert("Invalid Expiry"); valid=false; }
        if(!/^\d{3,4}$/.test(cvv)){ alert("Invalid CVV"); valid=false; }
    }

    if(!valid) e.preventDefault();
});
</script>
</body>
</html>

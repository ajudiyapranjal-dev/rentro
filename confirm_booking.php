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
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Confirm Booking</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
body { font-family: 'Roboto', sans-serif; background: #f4f7fb; margin:0; padding:0; }
.container { max-width: 1200px; margin:40px auto; display:flex; flex-wrap:wrap; gap:30px; }
.section { flex:1 1 500px; background:#fff; padding:30px; border-radius:12px; box-shadow:0 10px 25px rgba(0,0,0,0.1); }
h2 { text-align:center; font-size:2em; color:#007BFF; margin-bottom:25px; }
.trip-info, .cab-info, .payment-info { background:#eef9ff; padding:20px 25px; border-radius:10px; margin-bottom:25px; }
.payment-selector button { display:inline-block; padding:12px 20px; margin:8px 5px; border-radius:8px; border:1px solid #ccc; background:#f0f0f0; color:#333; cursor:pointer; transition:0.3s; }
.payment-selector button:hover{ background:#007BFF; color:#fff; border-color:#007BFF; }
.payment-selector button.active{ background:#0056b3; color:#fff; border-color:#004080; }
.payment-form{ display:none; margin-top:15px; padding:15px; background:#eef9ff; border-radius:10px; }
#document_uploads{ display:none; margin-top:10px; }
form label{ margin:15px 0 5px; font-weight:500; }
form input, form select, form button{ padding:12px 15px; margin-bottom:12px; border-radius:8px; border:1px solid #ccc; font-size:1em; }
form button{ background:#007BFF; color:#fff; font-size:1.1em; border:none; cursor:pointer; }
form button:hover{ background:#0056b3; }
@media (max-width:1100px){ .container{ flex-direction: column; } }
</style>
<script>
function toggleDocumentUploads() {
    const drivingOption = document.getElementById('driving_option').value;
    const docUploads = document.getElementById('document_uploads');
    if(drivingOption==='self_drive'){
        docUploads.style.display='block';
        document.getElementById('driving_licence').required = true;
        document.getElementById('adhar_card').required = true;
        document.getElementById('age_confirmation').required = true;
    } else {
        docUploads.style.display='none';
        document.getElementById('driving_licence').required = false;
        document.getElementById('adhar_card').required = false;
        document.getElementById('age_confirmation').required = false;
    }
}

function showPayment(method){
    const cash = document.getElementById('payment-cash');
    const upi = document.getElementById('payment-upi');
    const card = document.getElementById('payment-card');
    cash.style.display=upi.style.display=card.style.display='none';
    document.getElementById('btn-cash').classList.remove('active');
    document.getElementById('btn-upi').classList.remove('active');
    document.getElementById('btn-card').classList.remove('active');

    if(method==='cash'){ cash.style.display='block'; document.getElementById('btn-cash').classList.add('active'); }
    if(method==='upi'){ upi.style.display='block'; document.getElementById('btn-upi').classList.add('active'); }
    if(method==='card'){ card.style.display='block'; document.getElementById('btn-card').classList.add('active'); }

    // Set hidden input value
    document.getElementById('payment_method').value=method;
}

window.onload = function(){
    const drivingSelect = document.getElementById('driving_option');
    if(drivingSelect) drivingSelect.addEventListener('change', toggleDocumentUploads);

    // Validate payment before submission
    document.getElementById('bookingForm').addEventListener('submit', function(e){
        const method = document.getElementById('payment_method').value;
        if(!method){
            alert('Please select a payment method!');
            e.preventDefault();
        }
    });
};
</script>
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
            <p><strong>Pickup Date:</strong> <?= $pickup_date?date("d-m-Y",strtotime($pickup_date)):"" ?></p>
            <p><strong>Pickup Time:</strong> <?= $pickup_time?date("h:i A",strtotime($pickup_time)):"" ?></p>
            <?php if($trip_type==='roundtrip' && $return_date): ?>
                <p><strong>Return Date:</strong> <?= date("d-m-Y",strtotime($return_date)) ?></p>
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
        <form id="bookingForm" method="POST" action="final_booking.php" enctype="multipart/form-data" autocomplete="off">
            <input type="hidden" name="cab_id" value="<?= htmlspecialchars($cab['id']) ?>">
            <input type="hidden" name="payment_method" id="payment_method" value="">

            <label for="name">Name</label>
            <input type="text" id="name" name="name" required placeholder="Enter your name">

            <label for="phone">Phone</label>
            <input type="tel" id="phone" name="phone" required placeholder="Enter your phone number">

            <label for="driving_option">Driving Option</label>
            <select id="driving_option" name="driving_option" required>
                <option value="" disabled selected>Select driving option</option>
                <option value="self_drive">Self Drive</option>
                <option value="with_driver">With Driver</option>
            </select>

            <div id="document_uploads">
                <label for="driving_licence">Driving Licence</label>
                <input type="file" id="driving_licence" name="driving_licence" accept=".jpg,.jpeg,.png,.pdf">
                <label for="adhar_card">Aadhaar Card</label>
                <input type="file" id="adhar_card" name="adhar_card" accept=".jpg,.jpeg,.png,.pdf">
                <label for="age_confirmation">Age Confirmation</label>
                <input type="file" id="age_confirmation" name="age_confirmation" accept=".jpg,.jpeg,.png,.pdf">
            </div>

            <div class="payment-info">
                <h3>Select Payment Method</h3>
                <div class="payment-selector">
                    <button type="button" id="btn-cash" onclick="showPayment('cash')">Cash on Pickup</button>
                    <button type="button" id="btn-upi" onclick="showPayment('upi')">UPI</button>
                    <button type="button" id="btn-card" onclick="showPayment('card')">Credit/Debit Card</button>
                </div>

                <div id="payment-cash" class="payment-form">
                    <p>Pay directly to driver at pickup.</p>
                </div>

                <div id="payment-upi" class="payment-form">
                    <label>Enter UPI ID</label>
                    <input type="text" name="upi_id" placeholder="example@upi">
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
                </div>
            </div>

            <button type="submit">Confirm Booking</button>
        </form>
    </div>
</div>
</body>
</html>

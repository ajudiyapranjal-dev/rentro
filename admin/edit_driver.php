<?php
// db_connect.php
$conn = new mysqli("localhost", "root", "", "rentro");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name      = $_POST['name'];
    $phone     = $_POST['phone'];
    $license   = $_POST['license_no'];   // use $license consistently
    $aadhar_no = $_POST['aadhar_no'];
    $status    = $_POST['status'];

    // 🔹 Validate Phone (exactly 10 digits)
    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        $message = "<div class='alert alert-danger'>❌ Phone number must be exactly 10 digits.</div>";
    }
    // 🔹 Validate Aadhar (exactly 12 digits)
    elseif (!preg_match("/^[0-9]{12}$/", $aadhar_no)) {
        $message = "<div class='alert alert-danger'>❌ Aadhaar number must be exactly 12 digits.</div>";
    }
    else {
        // 🔹 Check for duplicate license_no
        $check = $conn->prepare("SELECT id FROM drivers WHERE license_no = ?");
        $check->bind_param("s", $license);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "<div class='alert alert-danger'>❌ Driver with this license number already exists!</div>";
        } else {
            $stmt = $conn->prepare("INSERT INTO drivers (name, phone, license_no, aadhar_no, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $name, $phone, $license, $aadhar_no, $status);

            if ($stmt->execute()) {
                $message = "<div class='alert alert-success'>✅ Driver added successfully!</div>";
            } else {
                $message = "<div class='alert alert-danger'>❌ Error: " . $stmt->error . "</div>";
            }
        }
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Add Driver</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: #f7f7f7;
        }

        .container {
            margin-top: 60px;
            animation: slideFadeIn 0.8s ease-in-out;
        }

        @keyframes slideFadeIn {
            0% {
                transform: translateY(30px);
                opacity: 0;
            }
            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .btn-primary, .btn-secondary {
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }

        .btn-secondary:hover {
            background-color: #6c757d;
            transform: scale(1.05);
        }

        .form-control:focus {
            box-shadow: 0 0 5px #007bff;
        }
    </style>
</head>
<body>


<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">➕ Add New Driver</h2>
        
    </div>

    <?= $message ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Driver Name</label>
            <input type="text" name="name" class="form-control" required placeholder="Enter driver name">
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" 
                   name="phone" 
                   class="form-control only-digits" 
                   required 
                   maxlength="10" 
                   placeholder="Enter 10-digit phone number">
        </div>

        <div class="form-group">
            <label>License Number</label>
            <input type="text" 
            name="license_no" 
            class="form-control only-digits"
             required
              placeholder="Enter license number">
        </div>

        <div class="form-group">
            <label>Aadhar Card Number</label>
            <input type="text" 
                   name="aadhar_no" 
                   class="form-control only-digits" 
                   required 
                   maxlength="12" 
                   placeholder="Enter 12-digit Aadhaar number">
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="active" selected>Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">➕ Add Driver</button>
    </form>
</div>

<!-- 🔹 JavaScript: allow only numbers -->
<script>
document.querySelectorAll('.only-digits').forEach(input => {
    input.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, ''); // remove non-digits
    });
});
</script>

</body>
</html>
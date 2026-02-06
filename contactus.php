<?php 
include("connection.php"); 
$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $conn->real_escape_string($_POST['name']);
    $email   = $conn->real_escape_string($_POST['email']);
    $phone   = $conn->real_escape_string($_POST['phone']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO contact_messages (name,email,phone,message) 
            VALUES ('$name','$email','$phone','$message')";

    if ($conn->query($sql)) {
        $success = "✅ Your message has been sent successfully!";
    } else {
        $error = "❌ Something went wrong. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Contact Rentro</title>
<style>
/* ====== Common Styling ====== */
* { margin: 0; padding: 0; box-sizing: border-box; transition: all 0.3s ease; }
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: url('uploads/vanue6.jpeg') no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
}
.main-container {
    display: flex;
    justify-content: space-around;
    align-items: flex-start;
    min-height: 100vh;
    padding: 40px 20px 20px 20px;
    margin-top: 80px;
    flex-wrap: wrap;
    gap: 30px;
}

/* ====== Contact Info ====== */
.contact-info {
    flex: 1 1 350px;
    max-width: 450px;
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    animation: slideInLeft 0.8s forwards;
}
@keyframes slideInLeft {
    from { transform: translateX(-50px); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}
.contact-info h1 { font-weight: 600; margin-bottom: 15px; color: #ff6600; font-size: 28px; }
.contact-info p { margin-bottom: 10px; line-height: 1.5; }

/* ====== Form ====== */
form {
    flex: 1 1 350px;
    max-width: 450px;
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    animation: slideInRight 0.8s forwards;
}
@keyframes slideInRight {
    from { transform: translateX(50px); opacity: 0; }
    to   { transform: translateX(0); opacity: 1; }
}
label { display: block; margin-top: 15px; font-weight: 500; }
input[type="text"], input[type="email"], textarea {
    width: 100%; padding: 12px; margin-top: 5px; font-size: 14px;
    border: 1px solid #ccc; border-radius: 6px;
}
textarea { resize: vertical; min-height: 100px; }
button {
    background-color: #ff6600; color: #fff; font-weight: 700;
    margin-top: 20px; border: none; padding: 14px 25px;
    cursor: pointer; border-radius: 6px;
}
button:hover { background-color: #ff9933; transform: scale(1.05); }

/* ====== Alert Messages ====== */
.alert {
    margin-top: 15px; padding: 12px; border-radius: 6px;
    text-align: center; font-weight: bold;
}
.success { background: #d4edda; color: #155724; }
.error   { background: #f8d7da; color: #721c24; }
</style>
</head>
<body>
<?php include "navbar.php";?> 

<div class="main-container">

    <!-- Contact Info -->
    <div class="contact-info">
        <h1>Contact Rentro</h1>
        <p>Send us a message and we will get back to you as soon as possible!</p>
        <p><strong>📞 Call us at:</strong><br> <a href="tel:+917777880880">+91 7777 880 880</a></p>
        <p><strong>✉️ Email us at:</strong><br> <a href="mailto:support@Rentro.com">support@Rentro.com</a></p>
    </div>

    <!-- Contact Form -->
    <form method="POST" action="">
        <?php if ($success): ?>
            <div class="alert success"><?= $success ?></div>
        <?php elseif ($error): ?>
            <div class="alert error"><?= $error ?></div>
        <?php endif; ?>

        <label for="name">Name</label>
        <input type="text" name="name" placeholder="Enter your name" required>

        <label for="email">Email</label>
        <input type="email" name="email" placeholder="Enter your email id" required>

        <label for="phone">Phone</label>
        <input type="text" name="phone" placeholder="Enter your phone number" required>

        <label for="message">Your message</label>
        <textarea name="message" placeholder="Tell us your thoughts..." required></textarea>

        <button type="submit">SUBMIT</button>
    </form>
</div>

<?php include 'footer.php';?>
</body>
</html>

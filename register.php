<?php
include("connection.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $_POST['name'] ?? ''; // FIXED
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';


    // Check if email already exists
    $check = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        $message = "Email already registered!";
    } else {
        // Insert new user
        $sql = "INSERT INTO users (name, email, password) 
                VALUES ('$name', '$email', '$password')";

        if (mysqli_query($conn, $sql)) {
            $message = "Registration successful! <a href='user_login.php'>Login Here</a>";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Rentro</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      height: 100vh;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      /* ✅ Background Image Link */
      background: url("https://images.unsplash.com/photo-1525609004556-c46c7d6cf023") no-repeat center center/cover;
    }

     .container {
      position: relative;
      width: 350px;
      background: rgba(0, 0, 0, 0.7);
      padding: 50px 30px 30px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.6);
      color: #fff;
      text-align: center;
    }
    h2 {
      margin-bottom: 20px;
      color: #fffefeff;
    }

    .form-group {
      text-align: left;
      margin-bottom: 15px;
    }

    label {
      font-weight: bold;
      font-size: 14px;
      display: block;
      margin-bottom: 5px;
      color: #ffffffff;
    }

    input {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
      outline: none;
      transition: 0.3s;
    }

    input:focus {
      border-color: #2193b0;
    }

    button {
      width: 100%;
      padding: 12px;
      background: #2c2cc7;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s;
    }

    button:hover {
      background: #1a1a99;
    }

   .msg{
    color:blue;
    text-align: center;
   }

   
  </style>
</head>
<body>
  <div class="container">
    <h2>Register</h2>
    <form method="POST" >
      <div class="form-group">
        <label>Username</label>
        <input type="text" placeholder="Full name" name="username" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" placeholder="Email" name="email" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" placeholder="Passwo" name="password" required>
      </div>
      
      <button type="submit">Register</button>
     
    </form>
    <div class="msg"><?php echo $message; ?></div>
    
  </div>
</body>
</html>

<?php
session_start();
include("connection.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$username' LIMIT 1";

    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        if ($user['password'] === $password) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: home.php");
            exit();
        } else {
            $message = "Invalid password!";
        }
    } else {
        $message = "No user found!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login - Rentro</title>
  <style>
    body {
      font-family: Arial, sans-serif;
       /* ✅ Background Image Link */
      background: url("https://images.unsplash.com/photo-1525609004556-c46c7d6cf023") no-repeat center center/cover;
      margin: 0;
      padding: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }
    .login-box {
      background: #060303ff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 6px 15px rgba(102, 71, 71, 0.2);
      width: 350px;
      text-align: center;
      animation: fadeIn 0.5s ease-in-out;
    }
    .login-box h2 {
      margin-bottom: 20px;
      color: #fdfbfbff;
    }
    .form-group {
      text-align: left;
      margin-bottom: 15px;
    }
    .form-group label {
      font-weight: bold;
      font-size: 14px;
      color: #ffffffff;
    }
    .form-group input {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      margin-top: 5px;
      transition: border 0.2s;
    }
    .form-group input:focus {
      border: 1px solid #6666ff;
      outline: none;
    }
    .btn {
      width: 100%;
      padding: 12px;
      background: #3333cc;
      color: #fff;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      font-weight: bold;
      transition: background 0.3s;
    }
    .btn:hover {
      background: #000099;
    }
    .error {
      color: red;
      margin-bottom: 15px;
    }
    p {
      font-size: 14px;
      margin-top: 15px;
    }
    a {
      color: #0404edff;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
      
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Login to Rentro</h2>
    <?php if ($message): ?><p class="error"><?= $message ?></p><?php endif; ?>
    <form method="POST">
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" required>
      </div>
      
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required>
      </div>
      
      <button type="submit" class="btn">Login</button>
    </form>
    <p>Don’t have an account? <a href="register.php">Register here</a></p>
  </div>
</body>
</html>

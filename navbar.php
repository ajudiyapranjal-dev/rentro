<?php 

?>
<head>
  <meta charset="UTF-8">
  <title>Rentro Navbar</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    /* Avatar */
    .user-avatar {
      width: 40px;
      height: 40px;
      background-color: #b07a78;
      color: #fff;
      border-radius: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
      font-weight: bold;
      font-size: 18px;
      cursor: pointer;
    }

    .dropdown { position: relative; display: inline-block; }

    /* Dropdown container */
    .dropdown-content {
      display: none;
      position: absolute;
      top: 50px;
      right: 0;
      background-color: #fff;
      min-width: 250px;
      box-shadow: 0px 8px 16px rgba(0,0,0,0.2);
      border-radius: 12px;
      overflow: hidden;
      z-index: 1;
      font-family: Arial, sans-serif;
    }

    /* Profile header */
    .dropdown-content .profile-header {
      padding: 15px;
      background-color: #f5f5f5;
      border-bottom: 1px solid #ddd;
      text-align: center;
    }

    .dropdown-content .profile-header .big-avatar {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: #b07a78;
      color: #fff;
      font-size: 28px;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0 auto 10px auto;
    }

    .dropdown-content .profile-header .user-email {
      font-size: 13px;
      color: #555;
    }

    /* Links */
    .dropdown-content a {
      color: #333;
      padding: 12px 15px;
      text-decoration: none;
      display: block;
      font-size: 14px;
    }
    .dropdown-content a:hover { background-color: #f1f1f1; }

    /* Show on hover */
    .dropdown:hover .dropdown-content { display: block; }
  </style>
</head>

<header class="uber-navbar">
  <div class="nav-left">
    <a href="home.php" class="logo">
      <img src="Rentro.png" alt="Rentro Logo" class="logo-img">
    </a>
    <a href="home.php">Home</a>
    <a href="ride.php">Ride</a>
    <a href="drive.php">Drive</a>
    <div class="dropdown">
      <a href="#">About <i class="fas fa-chevron-down"></i></a>
      <div class="dropdown-content">
        <a href="aboutus.php">About us</a>
        <a href="Rentro_work.php">How Rentro works</a>
        <a href="popular.php">Popular Routes</a>
      </div>
    </div>
  </div>

  <div class="nav-right">
    <a href="help.php">Help</a>
    <a href="contactus.php" class="contact-link"><i class="fas fa-phone"></i> Contact Us</a>

    <div class="profile-container">
      <?php 
      if (isset($_SESSION['email']) && !empty($_SESSION['email'])) {
          $firstLetter = strtoupper(substr($_SESSION['email'], 0, 1));
          $userEmail   = $_SESSION['email'];

          echo '
          <div class="dropdown user-profile">
            <div class="user-avatar">'.$firstLetter.'</div>
            <div class="dropdown-content">
              <div class="profile-header">
                <div class="big-avatar">'.$firstLetter.'</div>
                <div class="user-email">'.$userEmail.'</div>
              </div>
              <a href="profile.php"><i class="fas fa-user"></i> Manage Profile</a>
              <a href="logout_user.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
          </div>';
      } else {
          echo '<a href="signup.php" class="signup-btn">Sign up</a>';
          echo '<a href="user_login.php" style="color: #ece7e6ff; font-size: 15px; margin-left:10px;">Login</a>';
      }
      ?>
    </div>
  </div>
</header>

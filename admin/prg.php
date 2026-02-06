<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Menu in Box</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 20px;
      background: #f3faf3ff;
    }
    .admin-menu-box {
      width: 250px;
      background: black;
      border: 1px solid ;
      border-radius: 6px;
      box-shadow: 0 2px 6px rgba(4, 4, 4, 0.1);
      padding: 20px;
    }
    .admin-menu-box h2 {
      margin-top: 0;
      font-size: 20px;
      border-bottom: 1px solid #ccc;
     
      padding-bottom: 10px;
    }
    .admin-menu-box ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    .admin-menu-box li {
      margin: 15px 0;
    }
    .admin-menu-box a {
      text-decoration: none;
      color: #897;
      font-weight: 600;
      display: block;
      padding: 8px 12px;
      border-radius: 4px;
    }
    .admin-menu-box a:hover {
      background-color: #007bff;
      color: white;
    }
  </style>
</head>
<body>
  <div class="admin-menu-box">
    <h2>Admin Menu</h2>
    <ul>
      <li><a href="dashboard.php">Dashboard</a></li>
      <li><a href="#">Users</a></li>
      <li><a href="#">Settings</a></li>
      <li><a href="#">Reports</a></li>
      <li><a href="#">Logout</a></li>
    </ul>
  </div>
</body>
</html>

<?php
// ✅ Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "rentro"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}

// ✅ Fetch only cities
$sql = "SELECT city_name FROM cities ORDER BY city_name ASC";
$result = $conn->query($sql);

$locations = [];
while($row = $result->fetch_assoc()){
    $locations[] = $row['city_name'];
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Local Cab Booking</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f2f5;
      margin: 0;
      padding: 0;
    }
    .booking-form {
      max-width: 1100px;
      margin: 40px auto;
      padding: 25px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }
    .form-row {
      display: grid;
      grid-template-columns: repeat(4, 1fr); /* 4 equal columns */
      gap: 20px;
      margin-bottom: 20px;
      align-items: end;
    }
    .form-group {
      position: relative;
    }
    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
      font-size: 14px;
      color: #333;
    }
    input, select {
      border: 1px solid #ccc;
      border-radius: 6px;
      padding: 10px;
      font-size: 14px;
      width: 100%;
      box-sizing: border-box;
      transition: border 0.2s ease;
      background: #fff;
    }
    input:focus, select:focus {
      border-color: #18457dff;
      outline: none;
    }
    /* Dropdown Search */
    .dropdown {
      position: relative;
      width: 100%;
    }
    .dropdown-list {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      right: 0;
      max-height: 200px;
      overflow-y: auto;
      background: #fff;
      border: 1px solid #ccc;
      border-radius: 6px;
      box-shadow: 0 6px 12px rgba(0,0,0,0.1);
      z-index: 1000;
    }
    .dropdown-list div {
      padding: 10px;
      cursor: pointer;
      font-size: 14px;
    }
    .dropdown-list div:hover {
      background: #f0f0f0;
    }
    .btn-wrapper {
      text-align: center;
      margin-top: 25px;
    }
    .explore-btn {
      padding: 12px 30px;
      background: #ff6600;
      color: #fff;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      font-size: 16px;
      transition: background 0.3s ease;
    }
    .explore-btn:hover {
      background: #fd8433ff;
    }
    @media (max-width: 900px) {
      .form-row { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 600px) {
      .form-row { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

  <form method="POST" action="select_cab.php" class="booking-form">
    <input type="hidden" name="trip_type" value="local">

    <div class="form-row">
      <!-- CITY -->
      <div class="form-group">
        <label for="city">CITY</label>
        <div class="dropdown">
          <input type="text" id="city" name="user_pickup" placeholder="Enter City" autocomplete="off" required>
          <div class="dropdown-list" id="cityList"></div>
        </div>
      </div>

      <!-- DATE -->
      <div class="form-group">
        <label for="date">DATE</label>
        <input type="date" id="date" name="date" required>
      </div>

      <!-- TIME -->
      <div class="form-group">
        <label for="time">TIME</label>
        <input type="time" id="time" name="time" required>
      </div>

      <!-- HOURS -->
      <div class="form-group">
        <label for="hours">No. of Hours</label>
        <select id="hours" name="hours" required>
          <option value="">Select Hours</option>
          <option value="4">4 Hours</option>
          <option value="8">8 Hours</option>
          <option value="12">12 Hours</option>
        </select>
      </div>
    </div>

    <div class="btn-wrapper">
      <button type="submit" class="explore-btn">EXPLORE CABS</button>
    </div>
  </form>

  <script>
    const locations = <?php echo json_encode($locations); ?>;

    function setupDropdown(inputId, listId) {
      const input = document.getElementById(inputId);
      const list = document.getElementById(listId);

      input.addEventListener("input", function() {
        const value = this.value.toLowerCase();
        list.innerHTML = "";
        if (value) {
          const filtered = locations.filter(loc => loc.toLowerCase().includes(value));
          filtered.forEach(loc => {
            const div = document.createElement("div");
            div.textContent = loc;
            div.onclick = function() {
              input.value = loc;
              list.style.display = "none";
            };
            list.appendChild(div);
          });
          list.style.display = filtered.length ? "block" : "none";
        } else {
          list.style.display = "none";
        }
      });

      document.addEventListener("click", function(e) {
        if (!list.contains(e.target) && e.target !== input) {
          list.style.display = "none";
        }
      });
    }

    setupDropdown("city", "cityList");

    // ✅ Restrict date to today or later
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('date').min = today;
  </script>

</body>
</html>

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

// ✅ Fetch cities, places, villages in one UNION list
$sql = "
    SELECT city_name AS location, 'City' AS type FROM cities
    UNION 
    SELECT place_name AS location, 'Place' AS type FROM places
    UNION 
    SELECT village_name AS location, 'Village' AS type FROM villages
    ORDER BY location ASC
";
$result = $conn->query($sql);

$locations = [];
while($row = $result->fetch_assoc()){
    $locations[] = $row['location'];
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Round Trip Cab Booking</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f2f5;
      margin: 0;
      padding: 0;
    }
    .booking-form {
      max-width: 850px;
      margin: 40px auto;
      padding: 25px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }
    .form-row {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      margin-bottom: 20px;
    }
    .form-group {
      flex: 1 1 220px;
      position: relative;
    }
    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
      font-size: 14px;
      color: #333;
    }
    input[type="text"], input[type="date"], input[type="time"] {
      border: 1px solid #ccc;
      border-radius: 6px;
      padding: 10px;
      font-size: 14px;
      width: 100%;
      box-sizing: border-box;
    }
    input:focus {
      border-color: #18457dff;
      outline: none;
    }
    .arrow-icon {
      align-self: flex-end;
      font-size: 24px;
      margin: 0 5px 25px 5px;
      color: #18457dff;
    }
    .dropdown {
      position: relative;
      width: 100%;
    }
    .dropdown input {
      width: 100%;
    }
    .dropdown-list {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      right: 0;
      max-height: 250px;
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
  </style>
</head>
<body>

  <form method="POST" action="select_cab.php" class="booking-form">
    <input type="hidden" name="trip_type" value="roundtrip">

    <div class="form-row">
      <div class="form-group">
        <label for="from">FROM</label>
        <div class="dropdown">
          <input type="text" id="from" name="user_pickup" placeholder="Enter Pickup Location" autocomplete="off" required>
          <div class="dropdown-list" id="fromList"></div>
        </div>
      </div>

      <div class="arrow-icon">⇆</div>

      <div class="form-group">
        <label for="to">TO</label>
        <div class="dropdown">
          <input type="text" id="to" name="user_drop" placeholder="Enter Drop Location" autocomplete="off" required>
          <div class="dropdown-list" id="toList"></div>
        </div>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="date">PICK UP DATE</label>
        <input type="date" id="date" name="date" required>
      </div>

      <div class="form-group">
        <label for="time">PICK UP TIME</label>
        <input type="time" id="time" name="time" required>
      </div>

      <div class="form-group">
        <label for="return_date">RETURN DATE</label>
        <input type="date" id="return_date" name="return_date" required>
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

    setupDropdown("from", "fromList");
    setupDropdown("to", "toList");

    // ✅ Restrict pick-up and return dates to today or later
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('date').min = today;
    document.getElementById('return_date').min = today;
  </script>

</body>
</html>

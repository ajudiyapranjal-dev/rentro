
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Airport Cab Booking</title>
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
      background: #f5f5f5;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }
    .form-row {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      margin-bottom: 20px;
      align-items: end;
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
    input, select {
      border: 1px solid #ccc;
      border-radius: 6px;
      padding: 10px;
      font-size: 14px;
      width: 100%;
      box-sizing: border-box;
      background: #fff;
      transition: border 0.2s ease;
      height: 42px;              /* ✅ uniform height */
      line-height: 20px;
    }
    input:focus, select:focus {
      border-color: #18457dff;
      outline: none;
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
    /* Responsive */
    @media (max-width: 900px) {
      .form-row {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>
  <form method="POST" action="select_cab.php" class="booking-form">
    <input type="hidden" name="trip_type" value="airport">

    <!-- Row 1 -->
    <div class="form-row">
      <!-- Trip Type -->
      <div class="form-group">
        <label for="airport_trip">TRIP</label>
        <select id="airport_trip" name="airport_trip" onchange="toggleAirportTrip()" required>
          <option value="drop">Drop to Airport</option>
          <option value="pickup">Pickup from Airport</option>
        </select>
      </div>

      <!-- Pickup Address -->
      <div class="form-group" id="pickup_address_group">
        <label for="pickup_address">PICKUP ADDRESS</label>
        <input type="text" id="pickup_address" placeholder="Enter Pickup Location" list="cityList">
      </div>

      <!-- Drop Address -->
      <div class="form-group" id="drop_address_group" style="display:none;">
        <label for="drop_address">DROP ADDRESS</label>
        <input type="text" id="drop_address" placeholder="Enter Drop Location" list="cityList">
      </div>

      <!-- Airport Dropdown -->
      <div class="form-group" id="airport_group">
        <label id="airport_label" for="airport_terminal">DROP AIRPORT</label>
        <select id="airport_terminal">
          <?php foreach ($airports as $airport): ?>
            <option value="<?= htmlspecialchars($airport) ?>"><?= htmlspecialchars($airport) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <!-- Row 2 (Date & Time) -->
    <div class="form-row">
      <div class="form-group">
        <label for="date">PICK UP DATE</label>
        <input type="date" id="date" name="date" required>
      </div>

      <div class="form-group">
        <label for="time">PICK UP TIME</label>
        <input type="time" id="time" name="time" required>
      </div>
    </div>

    <!-- Button -->
    <div class="btn-wrapper">
      <button type="submit" class="explore-btn">EXPLORE CABS</button>
    </div>
  </form>

  <!-- City Datalist -->
  <datalist id="cityList">
    <?php foreach ($cities as $city): ?>
      <option value="<?= htmlspecialchars($city) ?>">
    <?php endforeach; ?>
  </datalist>

  <script>
    function toggleAirportTrip() {
      let trip = document.getElementById("airport_trip").value;
      let pickupGroup = document.getElementById("pickup_address_group");
      let dropGroup   = document.getElementById("drop_address_group");
      let airportLabel = document.getElementById("airport_label");
      let airportSelect = document.getElementById("airport_terminal");

      let pickupInput = document.getElementById("pickup_address");
      let dropInput   = document.getElementById("drop_address");

      // Reset names first
      pickupInput.removeAttribute("name");
      dropInput.removeAttribute("name");
      airportSelect.removeAttribute("name");

      if (trip === "drop") {
        pickupGroup.style.display = "block";  
        dropGroup.style.display   = "none";   
        airportLabel.textContent  = "DROP AIRPORT";

        pickupInput.setAttribute("name", "user_pickup");
        airportSelect.setAttribute("name", "user_drop");

      } else {
        pickupGroup.style.display = "none";    
        dropGroup.style.display   = "block";   
        airportLabel.textContent  = "PICKUP AIRPORT";

        airportSelect.setAttribute("name", "user_pickup");
        dropInput.setAttribute("name", "user_drop");
      }
    }
    // run on page load
    toggleAirportTrip();

    // Set min date = today
    const dateInput = document.getElementById('date');
    const today = new Date().toISOString().split('T')[0];
    dateInput.min = today;
  </script>
</body>
</html>

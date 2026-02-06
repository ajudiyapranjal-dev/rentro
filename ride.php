<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book a Ride | Rentro</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', Tahoma, sans-serif;
      background: #fdfdfd;
      color: #333;
    }

    /* Split Layout */
    .ride-split {
      display: grid;
      grid-template-columns: 45% 55%;
      gap: 25px;
      padding: 40px 60px;
      min-height: calc(100vh - 80px);
      background: linear-gradient(120deg, #fff 50%, #fff6f0 50%);
    }

    /* Left - Form */
    .form-side {
      display: flex;
      justify-content: center;
      align-items: flex-start;
    }

    .booking-card {
      width: 100%;
      max-width: 480px;
      background: #fff;
      padding: 30px;
      border-radius: 18px;
      box-shadow: 0px 12px 35px rgba(0,0,0,0.12);
      border: 1px solid #f0f0f0;
    }

    .booking-card h2 {
      text-align: center;
      margin-bottom: 20px;
      font-size: 26px;
      font-weight: 700;
      color: #ff5500;
    }

    .form-group { margin-bottom: 16px; }
    .form-group label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      font-size: 14px;
      color: #444;
    }

    .booking-card input,
    .booking-card select {
      width: 100%;
      padding: 12px 14px;
      border: 1px solid #ddd;
      border-radius: 10px;
      background: #fafafa;
      font-size: 14px;
      transition: all 0.3s ease;
    }

    .booking-card input:focus,
    .booking-card select:focus {
      border-color: #ff7a00;
      background: #fff;
      box-shadow: 0 0 0 2px rgba(255,122,0,0.25);
      outline: none;
    }

    .form-row {
      display: flex;
      gap: 12px;
    }
    .form-row .form-group { flex: 1; }

    .explore-btn {
      width: 100%;
      padding: 14px;
      background: linear-gradient(90deg, #ff7a00, #ff5500);
      color: #fff;
      border: none;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
      margin-top: 8px;
    }
    .explore-btn:hover {
      background: linear-gradient(90deg, #ff5500, #e64500);
      transform: translateY(-2px);
      box-shadow: 0px 8px 20px rgba(255,85,0,0.3);
    }

    /* Right - Map */
    .map-side {
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .map-container {
      width: 100%;
      height: 550px;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0px 12px 35px rgba(0,0,0,0.15);
    }

    @media(max-width: 992px) {
      .ride-split { grid-template-columns: 1fr; }
      .map-container { height: 300px; margin-top: 20px; }
    }
  </style>
</head>
<body>

  <?php include 'navbar.php';?>

  <section class="ride-split">
    <!-- Left Form -->
    <div class="form-side">
      <div class="booking-card">
        <h2>🚖 Book Your Ride</h2>

        <!-- Trip Type -->
        <div class="form-group">
          <label>Trip Type</label>
          <select id="trip_type">
            <option value="oneway" selected>One Way</option>
            <option value="roundtrip">Round Trip</option>
            <option value="local">Local</option>
            <option value="airport">Airport</option>
          </select>
        </div>

        <!-- Oneway Form -->
        <form id="oneway_form" class="trip-form" action="select_cab.php" method="POST">
          <input type="hidden" name="trip_type" value="oneway">

          <div class="form-group">
            <label>Pickup Location</label>
            <input type="text" name="user_pickup" required>
          </div>

          <div class="form-group">
            <label>Drop Location</label>
            <input type="text" name="user_drop" required>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Date</label>
              <input type="date" name="date" required>
            </div>
            <div class="form-group">
              <label>Time</label>
              <input type="time" name="time" required>
            </div>
          </div>

          <button type="submit" class="explore-btn">Explore Cabs</button>
        </form>

        <!-- Round Trip Form -->
        <form id="roundtrip_form" class="trip-form" action="select_cab.php" method="POST" style="display:none;">
          <input type="hidden" name="trip_type" value="roundtrip">

          <div class="form-group">
            <label>Pickup Location</label>
            <input type="text" name="user_pickup" required>
          </div>

          <div class="form-group">
            <label>Drop Location</label>
            <input type="text" name="user_drop" required>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Start Date</label>
              <input type="date" name="start_date" required>
            </div>
            <div class="form-group">
              <label>End Date</label>
              <input type="date" name="end_date" required>
            </div>
          </div>

          <div class="form-group">
            <label>Pickup Time</label>
            <input type="time" name="time" required>
          </div>

          <button type="submit" class="explore-btn">Explore Cabs</button>
        </form>

        <!-- Local Form -->
        <form id="local_form" class="trip-form" action="select_cab.php" method="POST" style="display:none;">
          <input type="hidden" name="trip_type" value="local">

          <div class="form-group">
            <label>Pickup Location</label>
            <input type="text" name="user_pickup" required>
          </div>

          <div class="form-group">
            <label>Date</label>
            <input type="date" name="date" required>
          </div>

          <div class="form-group">
            <label>Time</label>
            <input type="time" name="time" required>
          </div>

          <button type="submit" class="explore-btn">Explore Cabs</button>
        </form>

        <!-- Airport Form -->
        <form id="airport_form" class="trip-form" action="select_cab.php" method="POST" style="display:none;">
          <input type="hidden" name="trip_type" value="airport">
           
          <div class="form-group">
        <label for="airport_trip">TRIP</label>
        <select id="airport_trip" name="airport_trip" onchange="toggleAirportTrip()" required>
          <option value="drop">Drop to Airport</option>
          <option value="pickup">Pickup from Airport</option>
        </select>
      </div>
          <div class="form-group">
            <label>Pickup Location</label>
            <input type="text" name="user_pickup" required>
          </div>

          <div class="form-group">
            <label>Airport Name</label>
            <input type="text" name="airport_name" required>
          </div>

          <div class="form-group">
            <label>Date</label>
            <input type="date" name="date" required>
          </div>

          <div class="form-group">
            <label>Time</label>
            <input type="time" name="time" required>
          </div>

          <button type="submit" class="explore-btn">Explore Cabs</button>
        </form>

      </div>
    </div>

    <!-- Right Map -->
    <div class="map-side">
      <div class="map-container">
        <iframe 
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d241317.11609768446!2d72.74109958533105!3d19.082197839512726!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b63d0698a7cd%3A0xdeb60e0131d3b65f!2sMumbai%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1676012000000!5m2!1sen!2sin" 
          width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
        </iframe>
      </div>
    </div>
  </section>

  <?php include 'footer.php';?>

  <script>
    const tripTypeSelect = document.getElementById("trip_type");
    const forms = document.querySelectorAll(".trip-form");

    tripTypeSelect.addEventListener("change", function() {
      forms.forEach(f => f.style.display = "none");
      document.getElementById(this.value + "_form").style.display = "block";
    });
  </script>
</body>
</html>

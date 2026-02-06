<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Explore Cabs</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f7f9fc; margin:0; padding:0; }
    .trip-form { max-width: 900px; margin: 40px auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
    .trip-type { text-align: center; margin-bottom: 20px; }
    .trip-type button { padding: 10px 20px; border: none; border-radius: 6px; margin: 5px; cursor: pointer; }
    .active { background: #00aaff; color: #fff; }
    .form-row { display: flex; gap: 15px; margin-bottom: 15px; }
    .form-row input { flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 6px; }
    .submit-btn { background: #ff6600; color: #fff; border: none; padding: 15px; width: 100%; font-size: 16px; border-radius: 6px; cursor: pointer; }
    .submit-btn:hover { background: #e65c00; }
  </style>
</head>
<body>

  <div class="trip-form">
    <form action="select_car.php" method="POST">
      <div class="trip-type">
        <button type="button" class="active">ONE WAY</button>
        <button type="button">ROUND TRIP</button>
        <button type="button">LOCAL</button>
        <button type="button">AIRPORT</button>
        <input type="hidden" name="trip_type" value="One way" id="trip_type">
      </div>

      <div class="form-row">
        <input type="text" name="from_city" placeholder="Enter Pickup Location" required>
        <input type="text" name="to_city" placeholder="Enter Drop Location" required>
        <input type="date" name="pickup_date" required>
      </div>

      <div class="form-row">
        <input type="time" name="pickup_time" required>
      </div>

      <button type="submit" class="submit-btn">EXPLORE CABS</button>
    </form>
  </div>

  <script>
    // ✅ Trip type button selection
    const buttons = document.querySelectorAll(".trip-type button");
    const hiddenInput = document.getElementById("trip_type");
    buttons.forEach(btn => {
      btn.addEventListener("click", () => {
        buttons.forEach(b => b.classList.remove("active"));
        btn.classList.add("active");
        hiddenInput.value = btn.textContent.trim();
      });
    });
  </script>

</body>
</html>

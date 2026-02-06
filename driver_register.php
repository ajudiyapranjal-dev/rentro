<!-- Driver Signup Form (Popup) -->
<div id="driverForm" class="driver-form-overlay">
  <div class="driver-form">
    <span class="close-btn" onclick="document.getElementById('driverForm').style.display='none'">&times;</span>
    <h2>🚘 Driver Application Form</h2>
    <form action="driver_register.php" method="POST">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" required>
      </div>
      <div class="form-group">
        <label>Phone Number</label>
        <input type="text" name="phone" required>
      </div>
      <div class="form-group">
        <label>License Number</label>
        <input type="text" name="license_no" required>
      </div>
      <div class="form-group">
        <label>City</label>
        <input type="text" name="city" required>
      </div>
      <button type="submit" class="submit-btn">Submit Application</button>
    </form>
  </div>
</div>

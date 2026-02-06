<!-- footer.php -->
<footer class="footer">
  <div class="footer-container">
    <!-- About Section -->
    <div class="footer-section">
      <h3>Rentro Cabs</h3>
      <p>Your trusted partner for safe, reliable, and affordable cab booking services across India.</p>
    </div>

    <!-- Quick Links -->
    <div class="footer-section">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="home.php">Home</a></li>
        <li><a href="aboutus.php">About Us</a></li>
        <li><a href="services.php">Services</a></li>
        <li><a href="contactus.php">Contact</a></li>
      </ul>
    </div>

    <!-- Support -->
    <div class="footer-section">
      <h4>Support</h4>
      <ul>
        <li><a href="faq.php">FAQ</a></li>
        <li><a href="terms.php">Terms & Conditions</a></li>
        <li><a href="privacy.php">Privacy Policy</a></li>
      </ul>
    </div>

    <!-- Contact Info -->
    <div class="footer-section">
      <h4>Contact Us</h4>
      <p>📍 Rajkot, India</p>
      <p>📞 +91 98765 43210</p>
      <p>✉️ support@rentrocabs.com</p>

      <!-- Social Media -->
      <div class="social-icons">
        <a href="#"><i class="fab fa-facebook"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <p>© <?php echo date("Y"); ?> Rentro Cabs. All Rights Reserved.</p>
  </div>
</footer>

<!-- Add Font Awesome for social icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
.footer {
  background: #111;
  color: #fff;
  padding: 60px 0 20px;
  font-family: Arial, sans-serif;
}
.footer-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 20px;
  max-width: 1200px;
  margin: auto;
  padding: 0 20px;
}
.footer-section h3, .footer-section h4 {
  margin-bottom: 15px;
  color: #fdd835;
}
.footer-section p, 
.footer-section ul li a {
  color: #bbb;
  font-size: 14px;
  text-decoration: none;
}
.footer-section ul {
  list-style: none;
  padding: 0;
}
.footer-section ul li {
  margin: 8px 0;
}
.footer-section ul li a:hover {
  color: #fdd835;
}
.social-icons a {
  display: inline-block;
  margin-right: 10px;
  color: #bbb;
  font-size: 18px;
  transition: 0.3s;
}
.social-icons a:hover {
  color: #fdd835;
}
.footer-bottom {
  text-align: center;
  padding: 15px;
  border-top: 1px solid #333;
  margin-top: 20px;
  font-size: 14px;
  color: #aaa;
}
</style>

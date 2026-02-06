<?php
// about_us.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us - Rentro</title>
<style>
/* General styles */
body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    margin: 0;
    padding: 0;
}

h1, h2 {
    color: #007bff;
    text-align: center;
}

p, li {
    line-height: 1.8;
    color: #555;
    font-size: 16px;
}

ul {
    margin: 10px 0 20px 20px;
}

/* Container for sections */
.section {
    max-width: 900px;
    margin: 50px auto;
    background: #fff;
    padding: 40px 30px;
    border-radius: 10px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    opacity: 0;
    transform: translateY(50px);
    animation: fadeUp 1s forwards;
}

/* Animations */
@keyframes fadeUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Delay animation for multiple sections */
.section:nth-child(1) { animation-delay: 0.2s; }
.section:nth-child(2) { animation-delay: 0.5s; }
.section:nth-child(3) { animation-delay: 0.8s; }
.section:nth-child(4) { animation-delay: 1.1s; }

/* Responsive */
@media(max-width: 768px) {
    .section {
        margin: 20px;
        padding: 25px;
    }
}
</style>
</head>
<body>
<?php include 'navbar.php';?>
<!-- Section 1: About Company -->
<div class="section">
    <h1>About Rentro</h1>
    <p>
        Welcome to Rentro! We provide fast, reliable, and affordable cab and bike services at your fingertips. Our goal is to make your travel safe, comfortable, and hassle-free.
    </p>
    <p>
        Our fleet of modern vehicles and trained drivers ensure a premium experience, whether it’s a city ride, airport transfer, or long-distance journey.
    </p>
</div>

<!-- Section 2: Mission & Vision -->
<div class="section">
    <h2>Our Mission</h2>
    <p>
        To make urban travel accessible, safe, and comfortable for everyone.
    </p>
    <h2>Our Vision</h2>
    <p>
        To become the most trusted and preferred cab service platform in the country.
    </p>
</div>

<!-- Section 3: Why Choose Us -->
<div class="section">
    <h2>Why Choose Rentro?</h2>
    <ul>
        <li>24/7 Availability</li>
        <li>Trusted and Verified Drivers</li>
        <li>Affordable Pricing</li>
        <li>Easy Booking via Website or App</li>
        <li>Customer Satisfaction Guaranteed</li>
    </ul>
</div>

<!-- Section 4: Team -->
<div class="section">
    <h2>Meet Our Team</h2>
    <p>
        Our dedicated team of professionals works tirelessly to ensure your journey is smooth, safe, and enjoyable.
    </p>
    <p>
        We focus on customer satisfaction, safety, and innovation to provide the best possible travel experience every time you book with Rentro.
    </p>
</div>
<?php include 'footer.php';?>
</body>
</html>

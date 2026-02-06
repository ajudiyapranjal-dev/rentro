<?php
include("connection.php");


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Help -Rentro</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f8f9fa;
      margin: 0;
      padding: 0 20px;
      color: #333;
    }
    header {
      background-color: #ffc800ff;
      color: white;
      padding: 20px;
      text-align: center;
      font-size: 1.8rem;
    }
    main {
      max-width: 800px;
      margin: 30px auto;
      background: white;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      padding: 20px 30px;
    }
    h1 {
      text-align: center;
      margin-bottom: 1rem;
    }
    .faq-item {
      border-bottom: 1px solid #ddd;
      padding: 15px 0;
      cursor: pointer;
    }
    .faq-question {
      font-weight: bold;
      position: relative;
      padding-right: 20px;
    }
    .faq-question::after {
      content: '+';
      position: absolute;
      right: 0;
      top: 0;
      font-size: 1.5rem;
      transition: transform 0.3s ease;
    }
    .faq-item.open .faq-question::after {
      content: '-';
      transform: rotate(180deg);
    }
    .faq-answer {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.4s ease;
      padding-left: 10px;
      color: #555;
      margin-top: 8px;
    }
    .faq-item.open .faq-answer {
      max-height: 200px; /* enough to show the content */
    }
    footer {
      text-align: center;
      margin: 50px 0 20px;
      color: #666;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <?php include "navbar.php";?>
  <header>Rentro- Help Center</header>

  <main>
    <h1>Frequently Asked Questions</h1>

    <div class="faq-item">
      <div class="faq-question">How do I book a cab?</div>
      <div class="faq-answer">
        To book a cab, enter your pickup and drop locations on the homepage, select the type of cab you want, and confirm your booking. You will receive driver details once the booking is confirmed.
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question">What payment methods are accepted?</div>
      <div class="faq-answer">
        We accept credit/debit cards, mobile wallets, and cash payments. You can choose your preferred payment method during booking.
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question">Can I cancel my booking?</div>
      <div class="faq-answer">
        Yes, you can cancel your booking before the driver arrives without any cancellation charges. Cancellations after driver arrival may incur a fee.
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question">How can I contact the driver?</div>
      <div class="faq-answer">
        Once your booking is confirmed, you will receive the driver’s contact details on your booking confirmation screen and via SMS.
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question">What should I do if I face issues during the ride?</div>
      <div class="faq-answer">
        Please contact our customer support immediately through the app or call our helpline number available on the contact page.
      </div>
    </div>
  </main>


  <script>
    // Toggle FAQ answers open/close
    document.querySelectorAll('.faq-item').forEach(item => {
      item.querySelector('.faq-question').addEventListener('click', () => {
        item.classList.toggle('open');
      });
    });
  </script>
  <?php include 'footer.php';?>
</body>
</html>

<?php
$conn = new mysqli("localhost", "root", "", "rentro");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($_POST['setting'] as $key => $value) {
        $stmt = $conn->prepare("UPDATE setting SET setting_value = ? WHERE setting_key = ?");
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("ss", $value, $key);
        $stmt->execute();
        $stmt->close();
    }
 
}


?>

<?php
// Array of settings with labels, colors, and URLs
$settings = [
    
    
    ['label' => 'Invite Code Rates', 'color' => 'green', 'url' => 'invite_codes.php'],
    ['label' => 'Privacy Policy', 'color' => 'blue', 'url' => 'privacy_policy.php'],
    ['label' => 'Terms & Conditions', 'color' => 'pink', 'url' => '#terms-conditions'],
    ['label' => 'Offers & Updates', 'color' => 'gray', 'url' => 'offers.php'],
    
   
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Other Settings</title>
<style>
  body {
    background-color: #222;
    font-family: Arial, sans-serif;
    color: #fff;
    padding: 20px;
  }
  h2 {
    color: #ff0;
    font-weight: bold;
    margin-bottom: 20px;
  }
  .grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
  }
  a.box {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 70px;
    font-weight: bold;
    color: white;
    border-radius: 10px;
    text-decoration: none;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 0 5px rgba(0,0,0,0.5);
    position: relative;
    overflow: hidden;
  }
  a.box.gray { background-color: gray; }
  a.box.orange { background-color: #ff7f00; }
  a.box.blue { background-color: #1e90ff; }
  a.box.green { background-color: #2e8b57; }

  /* "Open in box" scale and shadow effect on hover */
  a.box:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(255,255,255,0.7);
    z-index: 10;
  }
  /* Optional: subtle shine animation on hover */
  a.box::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 100%;
    height: 200%;
    background: linear-gradient(120deg, transparent 0%, rgba(255,255,255,0.25) 50%, transparent 100%);
    transform: rotate(25deg);
    transition: left 0.7s ease;
    pointer-events: none;
  }
  a.box:hover::before {
    left: 150%;
  }
</style>
</head>
<body>
  
  <h2>Other Settings</h2>
  <div class="grid">
    <?php foreach ($settings as $setting): ?>
      <a href="<?= htmlspecialchars($setting['url']) ?>" class="box <?= htmlspecialchars($setting['color']) ?>">
        <?= htmlspecialchars($setting['label']) ?>
      </a>
    <?php endforeach; ?>
  </div>
</body>
</html>

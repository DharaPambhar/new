<?php
// ડેટાબેઝ કનેક્શન
$conn = new mysqli("localhost", "root", "", "perfume_palace");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// બધો જ કન્ટેન્ટ ફેચ કરો
$sql = "SELECT * FROM about_content ORDER BY id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us | Perfume Palace</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

  <style>
    :root {
      --deep-navy: #0a192f;      /* મુખ્ય ડાર્ક બ્લુ */
      --electric-blue: #0077ff;  /* બ્રાઈટ હાઈલાઈટ બ્લુ */
      --soft-blue: #f0f7ff;      /* બેકગ્રાઉન્ડ માટે આછો બ્લુ */
      --text-main: #1e293b;
    }

    body {
      font-family: 'Inter', sans-serif;
      margin: 0;
      background-color: var(--soft-blue);
      color: var(--text-main);
    }

    /* NAVBAR STYLES */
    .navbar {
      background: var(--deep-navy);
      padding: 15px 0;
      border-bottom: 2px solid var(--electric-blue);
    }

    .navbar .navbar-brand {
      font-family: 'Playfair Display', serif;
      color: #fff !important;
      font-size: 1.5rem;
      letter-spacing: 1px;
    }

    .navbar .nav-link {
      color: #cbd5e1 !important;
      font-weight: 500;
      transition: 0.3s;
      margin: 0 5px;
    }

    .navbar .nav-link:hover,
    .navbar .nav-link.active {
      color: var(--electric-blue) !important;
    }

    /* HERO SECTION */
    .about-hero {
      background: linear-gradient(135deg, #0a192f 0%, #001d3d 100%);
      color: #fff;
      padding: 100px 20px;
      text-align: center;
      border-bottom: 5px solid var(--electric-blue);
    }

    .about-hero h1 {
      font-family: 'Playfair Display', serif;
      font-size: 3.5rem;
      margin-bottom: 15px;
    }

    .about-hero p {
      color: #94a3b8;
      font-size: 1.2rem;
      max-width: 700px;
      margin: 0 auto;
    }

    /* ABOUT CONTENT SECTION */
    .about-section {
      padding: 80px 20px;
    }

    .about-card {
      background: #fff;
      border-radius: 20px;
      padding: 50px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.08);
      border: 1px solid rgba(0, 119, 255, 0.1);
    }

    .about-card h3 {
      font-family: 'Playfair Display', serif;
      color: var(--deep-navy);
      margin-top: 35px;
      margin-bottom: 20px;
      position: relative;
      display: inline-block;
    }

    /* હેડિંગ નીચે બ્લુ લાઈન */
    .about-card h3::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: -5px;
      width: 50px;
      height: 3px;
      background: var(--electric-blue);
    }

    .about-card p {
      line-height: 1.8;
      color: #475569;
      font-size: 1.05rem;
    }

    .about-card ul {
      list-style: none;
      padding: 0;
    }

    .about-card ul li {
      padding: 10px 0;
      color: #475569;
      display: flex;
      align-items: center;
    }

    .about-card ul li::before {
      content: '✓';
      color: var(--electric-blue);
      font-weight: bold;
      margin-right: 15px;
      background: rgba(0, 119, 255, 0.1);
      width: 25px;
      height: 25px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      font-size: 0.8rem;
    }

    @media (max-width: 768px) {
      .about-hero h1 { font-size: 2.5rem; }
      .about-card { padding: 30px; }
    }
  </style>
</head>
<body>
  <?php include_once 'layout.php';?>
<!-- 
<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="index.html">Perfume Palace</a>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
      <li class="nav-item"><a class="nav-link active" href="about.php">About</a></li>
      <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
      <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
      <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
      <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
    </ul>
  </div>
</nav> -->

<section class="about-hero">
  <h1>About Perfume Palace 🌸</h1>
  <p>
    Where luxury fragrances meet elegance, passion, and trust.
  </p>
</section>

<section class="about-section container">
  <div class="row g-4">
    <div class="col-md-12">
      <div class="about-card">
      <?php 
        if ($result->num_rows > 0) {
            // લૂપ દ્વારા દરેક સેક્શન પ્રિન્ટ કરો
            while($row = $result->fetch_assoc()) {
                echo "<h3>" . htmlspecialchars($row['section_title']) . "</h3>";
                echo "<p>" . nl2br(htmlspecialchars($row['section_text'])) . "</p>";
            }
        } else {
            echo "<p class='text-center'>No content found. Please add content from Admin Panel.</p>";
        }
        ?>

        

      </div>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
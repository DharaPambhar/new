<?php
// જો session_start() હજુ સુધી ન કર્યું હોય તો જ કરવું
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ડેટાબેઝ કનેક્શન (તમારી db_config.php ફાઈલ મુજબ)
include 'db_config.php'; 

// સામાન્ય લિંક્સ ફેચ કરો
$result = mysqli_query($con, "SELECT * FROM navbar_links WHERE is_active=1 ORDER BY position ASC");
?>

<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand text-white" href="index.php">Perfume Palace</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <?php
        // ડેટાબેઝ માંથી આવતી રેગ્યુલર લિંક્સ (Home, About, વગેરે)
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo '<li class="nav-item"><a class="nav-link text-white" href="'.$row['url'].'">'.$row['title'].'</a></li>';
            }
        }

        // --- લોગિન ચેક અને મેનૂ ફેરફાર ---
        if (isset($_SESSION['user_id'])) { 
            // જો યુઝર લોગિન હોય તો:
            ?>
            <li class="nav-item">
                <a class="nav-link text-white" href="cart.php">
                    <i class="fa-solid fa-cart-shopping"></i> Cart
                </a>
            </li>
            
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa-solid fa-user"></i> <?php echo $_SESSION['user_name']; ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="dashboard.php">Dashboard</a></li>
                    <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                </ul>
            </li>
            <?php 
        } else { 
            // જો યુઝર લોગિન ન હોય તો:
            ?>
            <li class="nav-item"><a class="nav-link text-white" href="login.php">Login</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="register.php">Register</a></li>
            <?php 
        } 
        ?>
      </ul>
    </div>
  </div>
</nav>
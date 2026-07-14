<?php
// ૧. સેશન શરૂ કરો
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ૨. ડેટાબેઝ કનેક્શન
include 'db_config.php'; 

// ૩. પ્રોડક્ટ્સ ફેચ કરો
$sql = "SELECT * FROM products WHERE status = 'Active' ORDER BY id ASC";
$result = mysqli_query($con, $sql);

// ૪. લોગીન છે કે નહીં ચેક કરો
$is_logged_in = isset($_SESSION['user_id']);
$wishlist_ids = [];

// જો લોગીન છે તો wishlist માં પ્રોડક્ટ્સના ID ફેચ કરો
if($is_logged_in) {
    $user_id = $_SESSION['user_id'];
    $wish_query = "SELECT product_id FROM wishlist WHERE user_id = $user_id";
    $wish_result = mysqli_query($con, $wish_query);
    while($wish_row = mysqli_fetch_assoc($wish_result)) {
        $wishlist_ids[] = $wish_row['product_id'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop | Perfume Palace</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --deep-navy: #0a192f;      
            --electric-blue: #0077ff;  
            --card-navy: #112240;      
            --soft-blue: #f0f7ff;      
            --text-silver: #cbd5e1;    
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--soft-blue); 
            margin: 0;
        }

        .navbar {
            background: var(--deep-navy) !important;
            padding: 15px 0;
            border-bottom: 2px solid var(--electric-blue);
        }

        .navbar .navbar-brand {
            font-family: 'Playfair Display', serif;
            color: #ffffff !important;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .navbar .nav-link { color: #cbd5e1 !important; margin: 0 5px; }
        .navbar .nav-link:hover, .navbar .nav-link.active { color: var(--electric-blue) !important; }

        .badge-custom {
            font-size: 0.65rem;
            padding: 2px 5px;
            border-radius: 50%;
            position: relative;
            top: -10px;
            left: -8px;
        }

        .shop-header { 
            padding: 80px 0; 
            background: linear-gradient(135deg, #0a192f 0%, #001d3d 100%);
            color: white;
            text-align: center;
            border-bottom: 5px solid var(--electric-blue);
        }

        .product-card { 
            background: var(--card-navy); 
            border-radius: 20px; 
            transition: all 0.4s ease; 
            overflow: hidden; 
            height: 100%; 
            border: 1px solid rgba(0, 119, 255, 0.1);
            color: white;
            position: relative;
        }

        .product-card:hover { transform: translateY(-10px); }

        .wishlist-icon {
            position: absolute;
            top: 15px;
            right: 15px;
            z-index: 10;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            cursor: pointer;
            transition: 0.3s;
            backdrop-filter: blur(5px);
        }

        .wishlist-icon:hover { background: white; color: #ff4d4d; }
        .wishlist-icon.active { color: #ff4d4d; background: white; }

        .product-card img { height: 250px; object-fit: cover; width: 100%; background: #fff; }
        .price-tag { color: var(--electric-blue); font-weight: 700; font-size: 1.2rem; }

        .btn-buy { 
            background: #0077ff !important;
            color: white !important; 
            padding: 10px 20px;
            border-radius: 10px; 
            font-weight: 600; 
            text-decoration: none; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            transition: 0.3s;
        }

        .btn-cart {
            background: rgba(255, 255, 255, 0.1);
            color: #0077ff !important;
            border: 1px solid #0077ff;
            padding: 10px 15px;
            border-radius: 10px;
            margin-left: 10px;
            display: flex;
            align-items: center;
        }

        .btn-cart:hover { 
            background: #0077ff !important; 
            color: white !important; 
        }
    </style>
</head>
<body>
    <?php include_once 'layout.php';?>

    <section class="shop-header">
        <div class="container">
            <h1>Our Perfume Collection 🌸</h1>
            <p style="color: var(--text-silver);">Luxury in every drop.</p>
        </div>
    </section>

    <div class="container my-5">
        <div class="row g-4">
        <?php
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $image_src = !empty($row['image']) ? $row['image'] : 'https://via.placeholder.com/250';
                $in_wishlist = in_array($row['id'], $wishlist_ids) ? 'active' : '';
                ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="product-card">
                        <div class="wishlist-icon <?php echo $in_wishlist; ?>" 
                             onclick="toggleWishlist(this, <?php echo $row['id']; ?>, '<?php echo addslashes($row['name']); ?>')">
                            <i class="fa-solid fa-heart"></i>
                        </div>

                        <img src="<?php echo $image_src; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                        
                        <div class="card-body text-center p-3 d-flex flex-column">
                            <h5 class="mt-2"><?php echo htmlspecialchars($row['name']); ?></h5>
                            <div class="price-tag mb-3">₹<?php echo number_format($row['price']); ?></div>
                            
                            <div class="d-flex justify-content-between mt-auto">
                                <a href="<?php echo $is_logged_in ? 'checkout.php?product_id='.$row['id'].'&quantity=1' : 'login.php'; ?>" class="btn btn-buy">Buy Now</a>
                                <?php if($is_logged_in): ?>
                                <button type="button" class="btn btn-primary" onclick="addToCart(<?php echo $row['id']; ?>, '<?php echo addslashes($row['name']); ?>', <?php echo $row['price']; ?>)">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                                <?php else: ?>
                                <a href="login.php" class="btn btn-primary">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div class='col-12 text-center'><h3 class='text-muted'>No products found!</h3></div>";
        }
        ?>
        </div>
    </div>

    <?php 
    if(file_exists('footer.php')) { include 'footer.php'; } 
    ?>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
    $(document).ready(function() {
        // Load wishlist count only if logged in
        <?php if($is_logged_in): ?>
        loadWishlistCount();
        <?php endif; ?>
    });

    function loadWishlistCount() {
        $.ajax({
            url: 'get_wishlist_count.php',
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                if(res.status === 'success') {
                    $('#wishCount').text(res.count);
                }
            },
            error: function() {
                console.log('Error loading wishlist count');
            }
        });
    }

    function toggleWishlist(element, productId, productName) {
        // Check if user is logged in (you can check via PHP, but for quick check)
        <?php if(!$is_logged_in): ?>
            if(confirm('Please login to add to wishlist. Go to login page?')) {
                window.location.href = 'login.php';
            }
            return;
        <?php endif; ?>
        
        $.ajax({
            url: 'add_to_wishlist.php',
            type: 'POST',
            data: {
                product_id: productId
            },
            dataType: 'json',
            success: function(res) {
                if (res.status === "success") {
                    $(element).addClass('active');
                    alert(productName + " added to Wishlist! ❤️");
                    loadWishlistCount();
                } else if (res.status === "removed") {
                    $(element).removeClass('active');
                    alert(productName + " removed from Wishlist!");
                    loadWishlistCount();
                } else if (res.status === "error") {
                    alert(res.message);
                    if(res.message === "Please login first") {
                        window.location.href = "login.php";
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                alert("Something went wrong. Please try again.");
            }
        });
    }

    function addToCart(productId, productName, productPrice) {
        <?php if(!$is_logged_in): ?>
            if(confirm('Please login to add to cart. Go to login page?')) {
                window.location.href = 'login.php';
            }
            return;
        <?php endif; ?>
        
        $.ajax({
            url: 'add_to_cart_process.php',
            type: 'POST',
            data: {
                product_id: productId,
                qty: 1
            },
            dataType: 'json',
            success: function(res) {
                if (res.status === "success") {
                    alert(productName + " added to cart! ✅");
                    let currentCount = parseInt($('#cartCount').text()) || 0;
                    $('#cartCount').text(currentCount + 1);
                } else {
                    alert("Error: " + res.message);
                    if(res.message === "Please login first") {
                        window.location.href = "login.php";
                    }
                }
            },
            error: function() {
                alert("Could not add to cart. Try again.");
            }
        });
    }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
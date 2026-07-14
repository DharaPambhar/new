<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>My Cart - Perfume Palace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">My Shopping Cart 🛒</h2>
    <div class="row">
        <div class="col-lg-9">
            <table class="table bg-white shadow-sm rounded">
                <thead class="table-dark">
                    <tr>
                        <th>Serial No.</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    if (isset($_SESSION['cart'])) {
                        foreach ($_SESSION['cart'] as $key => $value) {
                            $sr = $key + 1;
                            $total += $value['p_price'];
                            echo "<tr>
                                    <td>$sr</td>
                                    <td>$value[p_name]</td>
                                    <td>₹$value[p_price]</td>
                                    <td>1</td>
                                    <td>
                                        <form action='manage_cart.php' method='POST'>
                                            <button name='remove_item' class='btn btn-sm btn-outline-danger'>Remove</button>
                                            <input type='hidden' name='p_name' value='$value[p_name]'>
                                        </form>
                                    </td>
                                  </tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <div class="col-lg-3">
            <div class="card p-3 shadow-sm">
                <h4>Grand Total:</h4>
                <h3 class="text-primary">₹<?php echo number_format($total); ?></h3>
                <hr>
                <button class="btn btn-success w-100">Checkout (પૈસા ચૂકવો)</button>
            </div>
        </div>
    </div>
</div>

</body>
</html>




navbar update

<?php
$count = 0;
if (isset($_SESSION['cart'])) {
    $count = count($_SESSION['cart']);
}
?>
<a href="view_cart.php" class="btn btn-outline-light ms-2">
  Cart (<?php echo $count; ?>)
</a>




<style>

    .login-section {
      padding: 80px 20px;
      min-height: 85vh;
      display: flex;
      align-items: center;
    }

    .login-card {
      background: #0a192f; /* રજીસ્ટર કાર્ડ જેવું ડાર્ક બેકગ્રાઉન્ડ */
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.15);
      border: 1px solid rgba(0, 119, 255, 0.2);
      width: 100%;
      max-width: 450px; /* લોગિન માટે થોડું નાનું કાર્ડ */
      margin: 0 auto;
    }

    .login-card h2 {
      font-family: 'Playfair Display', serif;
      color: #ffffff; 
      text-align: center;
      margin-bottom: 30px;
      font-weight: 700;
    }
</style>
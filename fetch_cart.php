<?php
session_start();
include_once 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['html' => '<tr><td colspan="5" class="empty-cart">Please login to view cart</td></tr>', 'total' => 0]);
    exit();
}

$user_id = $_SESSION['user_id'];
$search = isset($_GET['search']) ? mysqli_real_escape_string($con, $_GET['search']) : '';

$query = "SELECT cart.id as cart_id, cart.quantity, products.id as product_id, products.name, products.price, products.image 
          FROM cart 
          JOIN products ON cart.product_id = products.id 
          WHERE cart.user_id = $user_id";

if (!empty($search)) {
    $query .= " AND products.name LIKE '%$search%'";
}

$result = mysqli_query($con, $query);
$html = '';
$total = 0;

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $subtotal = $row['price'] * $row['quantity'];
        $total += $subtotal;
        $image_src = !empty($row['image']) ? $row['image'] : 'https://via.placeholder.com/60';
        
        $html .= '<tr>
            <td>
                <img src="' . $image_src . '" class="product-img" alt="' . htmlspecialchars($row['name']) . '">
                <span class="product-name">' . htmlspecialchars($row['name']) . '</span>
            </td>
            <td>₹' . number_format($row['price'], 2) . '</td>
            <td>
                <div class="quantity-control">
                    <button class="qty-btn" onclick="updateQuantity(' . $row['cart_id'] . ', -1)">-</button>
                    <span class="qty-value">' . $row['quantity'] . '</span>
                    <button class="qty-btn" onclick="updateQuantity(' . $row['cart_id'] . ', 1)">+</button>
                </div>
            </td>
            <td>₹' . number_format($subtotal, 2) . '</td>
            <td>
            <a href="checkout.php?product_id=' . $row['product_id'] . '&quantity=' . $row['quantity'] . '" class="btn-buy-now">
                <i class="fas fa-bolt"></i> Buy Now
            </a>
            <button class="btn-remove" onclick="removeFromCart(' . $row['cart_id'] . ', \'' . addslashes($row['name']) . '\')">
                <i class="fas fa-trash"></i> Remove
            </button>
        </td>
        </tr>';
    }
} else {
    $html = '<tr><td colspan="5" class="empty-cart">
        <i class="fas fa-shopping-cart"></i><br>
        Your cart is empty!<br>
        <a href="shop.php">Continue Shopping →</a>
    </td></tr>';
}

echo json_encode(['html' => $html, 'total' => $total]);
?>
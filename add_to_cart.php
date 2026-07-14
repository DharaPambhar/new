<?php
session_start();

// 1. Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "perfume_palace";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Determine the User ID
// In a real app, you get this from the login session. 
// For testing purposes (since your table had user 1 and 2), we will force it to user 1 if not logged in.
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    $user_id = 1; // Change this to whatever test user you want, or handle login logic later
}

// 3. Process the AJAX POST request
if (isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);

    // Step A: Fetch the actual price from the products table (never trust frontend prices)
    $price_stmt = $conn->prepare("SELECT price FROM products WHERE product_id = ?");
    $price_stmt->bind_param("i", $product_id);
    $price_stmt->execute();
    $result_price = $price_stmt->get_result();

    if ($result_price->num_rows > 0) {
        $row = $result_price->fetch_assoc();
        $price = $row['price'];

        // Step B: Check if this user already has this exact product in their cart
        $check_stmt = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
        $check_stmt->bind_param("ii", $user_id, $product_id);
        $check_stmt->execute();
        $result_check = $check_stmt->get_result();

        if ($result_check->num_rows > 0) {
            // Step C1: Product is already in cart, just increase the quantity by 1
            $update_stmt = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?");
            $update_stmt->bind_param("ii", $user_id, $product_id);
            
            if ($update_stmt->execute()) {
                echo "success";
            } else {
                echo "Error updating quantity";
            }
        } else {
            // Step C2: Product is not in cart, insert a fresh row
            $insert_stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity, price) VALUES (?, ?, 1, ?)");
            $insert_stmt->bind_param("iid", $user_id, $product_id, $price);
            
            if ($insert_stmt->execute()) {
                echo "success";
            } else {
                echo "Error inserting into cart";
            }
        }
    } else {
        echo "Product not found";
    }
} else {
    echo "No product ID received";
}

$conn->close();
?>
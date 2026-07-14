<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['add_to_cart'])) {
        // જો કાર્ટ પહેલેથી બનેલું હોય
        if (isset($_SESSION['cart'])) {
            $items = array_column($_SESSION['cart'], 'p_name');
            
            // જો આઈટમ પહેલેથી કાર્ટમાં હોય
            if (in_array($_POST['p_name'], $items)) {
                echo "<script>alert('Item already added!'); window.location.href='shop.php';</script>";
            } else {
                $count = count($_SESSION['cart']);
                $_SESSION['cart'][$count] = array('p_id' => $_POST['p_id'], 'p_name' => $_POST['p_name'], 'p_price' => $_POST['p_price'], 'quantity' => 1);
                echo "<script>window.location.href='shop.php';</script>";
            }
        } else {
            // પહેલી વાર કાર્ટ બનાવો
            $_SESSION['cart'][0] = array('p_id' => $_POST['p_id'], 'p_name' => $_POST['p_name'], 'p_price' => $_POST['p_price'], 'quantity' => 1);
            echo "<script>window.location.href='shop.php';</script>";
        }
    }

    // આઈટમ રીમુવ કરવા માટે
    if (isset($_POST['remove_item'])) {
        foreach ($_SESSION['cart'] as $key => $value) {
            if ($value['p_name'] == $_POST['p_name']) {
                unset($_SESSION['cart'][$key]);
                $_SESSION['cart'] = array_values($_SESSION['cart']); // ઈન્ડેક્સ રીસેટ કરવા
                echo "<script>window.location.href='view_cart.php';</script>";
            }
        }
    }
}
?>
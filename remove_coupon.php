<?php
session_start();
header('Content-Type: application/json');

unset($_SESSION['applied_coupon']);
unset($_SESSION['discount_amount']);
unset($_SESSION['coupon_id']);

echo json_encode(['success' => true]);
?>
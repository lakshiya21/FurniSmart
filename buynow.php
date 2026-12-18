<?php
session_start();
include "db.php";

if (!isset($_SESSION['user'])) {
     "<script>
            alert('Please login to add this product to cart.');
            window.location.href='login1.php';
          </script>";
    
    exit();
}

$user_id = $_SESSION['user'];

$product_id = $_GET['product_id'];
$product_name = $_GET['product_name'];
$price = $_GET['price'];
$quantity = 1;

$sql = "INSERT INTO orders 
        (user_id, product_id, product_name, price, quantity)
        VALUES (?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "iisdi",
    $user_id,
    $product_id,
    $product_name,
    $price,
    $quantity
);

if (mysqli_stmt_execute($stmt)) {

    $order_id = mysqli_insert_id($conn);

    header("Location: order_success.php?order_id=" . $order_id);
    exit();

} else {
    echo "Order failed: " . mysqli_error($conn);
}
?>
<?php
session_start();
include "db.php";

if (!isset($_SESSION['user'])) {
    header("Location: login1.php");
    exit();
}

$user_id = $_SESSION['user'];

$product_id = $_POST['product_id'];
$product_name = $_POST['product_name'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];

$customer_name = $_POST['customer_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$payment_method = $_POST['payment_method'];

$delivery = 500;
$total_amount = ($price * $quantity) + $delivery;

$status = "Pending";

$sql = "INSERT INTO orders
        (user_id, product_id, product_name, price, quantity,
         total_amount, customer_name, email, phone, address,
         payment_method, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "iisdiidsssss",
    $user_id,
    $product_id,
    $product_name,
    $price,
    $quantity,
    $total_amount,
    $customer_name,
    $email,
    $phone,
    $address,
    $payment_method,
    $status
);

if (mysqli_stmt_execute($stmt)) {

    $order_id = mysqli_insert_id($conn);

    header("Location: ordersuccess.php?order_id=" . $order_id);
    exit();

} else {

    echo "Order failed: " . mysqli_error($conn);
}
?>
<?php
session_start();
include("db.php");

$product_id = $_GET['id'];

if (!isset($_SESSION['user'])) {
    echo "<script>
            alert('Please login to add this product to cart.');
            window.location.href='loginphp.php';
          </script>";
    exit();
}
$user_id = $_SESSION['user'];

// Product already in cart?
$check = mysqli_query($conn,
"SELECT * FROM cart WHERE user_id='$user_id' AND product_id='$product_id'");

if(mysqli_num_rows($check) > 0)
{
    // Increase quantity
    mysqli_query($conn,
    "UPDATE cart SET quantity=quantity+1
     WHERE user_id='$user_id' AND product_id='$product_id'");
}
else
{
    // First time add
    mysqli_query($conn,
    "INSERT INTO cart(user_id,product_id,quantity)
     VALUES('$user_id','$product_id',1)");
}

header("Location: cartdummy.php");
?>
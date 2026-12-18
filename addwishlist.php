<?php
session_start();
include("db.php");

if(!isset($_SESSION['user']))
{
    header("Location: loginphp.php");
    exit();
}

$user_id = $_SESSION['user'];
$product_id = (int)$_GET['id'];

// Already exists or not
$check = mysqli_query($conn,
"SELECT * FROM wishlist
WHERE user_id='$user_id'
AND product_id='$product_id'");

if(mysqli_num_rows($check)==0)
{
    mysqli_query($conn,
    "INSERT INTO wishlist(user_id,product_id)
    VALUES('$user_id','$product_id')");
}

header("Location: wishlist.php");
exit();
?>
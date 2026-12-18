<?php
session_start();
include("db.php");
if(!isset($_SESSION['user']))
{
    echo "error";
    exit;
}
$user_id = $_SESSION['user'];
if(isset($_POST['cart_id']) && isset($_POST['quantity']))
{
    $cart_id = intval($_POST['cart_id']);
    $quantity = intval($_POST['quantity']);
    if($quantity < 1)
    {
        $quantity = 1;
    }

    $sql = "UPDATE cart
            SET quantity='$quantity'
            WHERE id='$cart_id'
            AND user_id='$user_id'";
    if(mysqli_query($conn, $sql))
    {
        echo "success";
    }
    else
    {
        echo "error";
    }
}
else
{
    echo "error";
}
?>
<?php
session_start();
include("db.php");
if(isset($_GET['id']))
{
$id = (int)$_GET['id'];

mysqli_query($conn, "DELETE FROM cart WHERE id='$id'");

header("Location: cartdummy.php");
exit();
}
?>
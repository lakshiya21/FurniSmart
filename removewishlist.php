<?php
session_start();
include("db.php");

$id = (int)$_GET['id'];

mysqli_query($conn,"DELETE FROM wishlist WHERE id='$id'");

header("Location: wishlist.php");
exit();
?>
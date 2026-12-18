<?php
session_start();
include("db.php");

$user_id = $_SESSION['user'];

$sql = mysqli_query($conn,"
SELECT wishlist.id AS wid, products.*
FROM wishlist
JOIN products
ON wishlist.product_id = products.id
WHERE wishlist.user_id='$user_id'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Wishlist</title>
</head>
<body>

<h2>My Wishlist</h2>

<?php
while($row=mysqli_fetch_assoc($sql))
{
?>
<div style="border:1px solid #ccc;padding:15px;margin:10px;width:300px;">

<img src="<?php echo $row['image']; ?>" width="150"><br><br>

<b><?php echo $row['product_name']; ?></b><br>

₹<?php echo $row['price']; ?><br><br>

<a href="remove_wishlist.php?id=<?php echo $row['wid']; ?>">
<button>Remove</button>
</a>

</div>

<?php
}
?>

</body>
</html>
<?php
include("db.php");

$room=$_POST['room_type'];
$budget=$_POST['budget'];

$sql=mysqli_query($conn,"SELECT * FROM products WHERE room_type='$room' AND price<='$budget'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Recommended Products</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2 align="center">Recommended Products</h2>

<div class="products">

<?php
while($row=mysqli_fetch_assoc($sql))
{
?>

<div class="product">

<img src="<?php echo $row['image']; ?>">

<h3><?php echo $row['product_name']; ?></h3>

<p>₹<?php echo $row['price']; ?></p>

</div>

<?php } ?>

</div>

</body>
</html>
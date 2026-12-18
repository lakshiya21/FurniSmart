<?php
include("db.php");

$query = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>

<title>FurniSmart Products</title>

<style>

body
{
    font-family:Arial;
    background:#f5f1ed;
    margin:0;
}

.products
{
    width:90%;
    margin:40px auto;

    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:25px;
}

.product
{
    background:white;
    border-radius:12px;
    padding:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.product img
{
    width:100%;
    height:200px;
    object-fit:cover;
    border-radius:10px;
}

.product h3
{
    color:#5d4037;
}

.price
{
    color:#8d6e63;
    font-size:18px;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="products">

<?php

if(mysqli_num_rows($query) > 0)
{
    while($product = mysqli_fetch_assoc($query))
    {
?>

<div class="product">

<img src="uploads/<?php echo htmlspecialchars($product['image']); ?>">

<h3>
<?php echo htmlspecialchars($product['name']); ?>
</h3>

<p>
<?php echo htmlspecialchars($product['description']); ?>
</p>

<p class="price">
₹ <?php echo htmlspecialchars($product['price']); ?>
</p>

<p>
Category: <?php echo htmlspecialchars($product['category']); ?>
</p>

<p>
Material: <?php echo htmlspecialchars($product['material']); ?>
</p>

<p>
Room Size: <?php echo htmlspecialchars($product['room_size']); ?>
</p>

<p>
Color: <?php echo htmlspecialchars($product['color']); ?>
</p>

<p>
⭐ <?php echo htmlspecialchars($product['rating']); ?>
</p>
</div>
<?php
    }
}
else
{
    echo "<p>No products available.</p>";
}
?>
</div>
</body>
</html>
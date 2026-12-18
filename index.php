<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>FurniSmart</title>
<link rel="stylesheet" href="sty.css">
</head>
<body>

<!-- Navbar -->
<header>
    <div class="logo">FurniSmart</div>

    <nav>
        <a href="#">Home</a>
        <a href="categories.php">Categories</a>
        <a href="products.php">Products</a>
        <a href="recommend.php">Recommend</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </nav>

    <div class="search">
        <input type="text" placeholder="Search Products">
    </div>

    <div class="icons">
        <a href="wishlist.php">♡</a>
        <a href="cart.php">🛒</a>
        <a href="login1.php">Login</a>
    </div>
</header>

<!-- Hero -->
<section class="hero">
    <div class="hero-text">
        <h1>Find Perfect Furniture</h1>
        <p>Modern Furniture for Every Home</p>
        <a href="products.php" class="btn">Shop Now</a>
    </div>
</section>

<!-- Categories -->
<section id="category">

<h2>Shop By Category</h2>

<div class="category">

<div class="box">
<img src="image/sofa.jpg">
<h3>Living Room</h3>
</div>

<div class="box">
<img src="image/bed.jpg">
<h3>Bedroom</h3>
</div>

<div class="box">
<img src="image/table.jpg">
<h3>Dining Room</h3>
</div>

<div class="box">
<img src="image/office.webp">
<h3>Office Room</h3>
</div>

</div>

</section>

<!-- Products -->
<section id="products">

<h2>Featured Products</h2>

<div class="products">

<?php
include("db.php");

$sql=mysqli_query($conn,"SELECT * FROM products LIMIT 8");

while($row=mysqli_fetch_array($sql))
{
?>

<div class="card">

<img src="image/<?php echo $row['image']; ?>">

<h3><?php echo $row['product_name']; ?></h3>

<p>₹<?php echo $row['price']; ?></p>

<a href="product.php?id=<?php echo $row['id']; ?>" class="view">View</a>

<a href="add_cart.php?id=<?php echo $row['id']; ?>" class="cart">Add To Cart</a>

</div>

<?php
}
?>

</div>

</section>

<!-- Recommendation -->

<section class="recommend">

<h2>Need Recommendation?</h2>

<a href="recommend.php" class="btn">Get Recommendation</a>

</section>

<!-- Footer -->

<footer>

<p>© 2026 FurniSmart. All Rights Reserved.</p>

</footer>

</body>
</html>
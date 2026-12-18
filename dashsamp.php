<?php
session_start();
include 'db.php';

if(!isset($_SESSION['email']))
{
    header("Location: loginphp.php");
    exit();
}

$user = $_SESSION['user'];
$fullname=$_SESSION['fullname'];
?>

<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="dash.css">

</head>
<body>
<div class="container">
    <div class="sidebar">
        <div class="logo">
            <a href="main.php" class="home-arrow">&#8249;</a>
        </div>
            <h2>FurniSmart</h2>
        <ul>
            <li class="active"><a href="#">Home</a></li>
            <li><a href="profile.php">Profile</a></li>
            <li><a href="recom.php">Recommendation</a></li>
            <li><a href="cart.php">My Cart</li>
            <li><a href="order.php">Orders</a></li>
            <li><a href="setting.php">Settings</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
    <div class="main">
        <div class="top">
            <div>
                <h2>Hi, Welcome <?php echo $fullname; ?> 👋</h2>
            </div>
        <form method="GET" action="">
    <input type="text" name="search" placeholder="Search Product..."
           value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
    <button type="submit">Search</button>
</form>
<br>
            
        </div>
        <div class="banner">
            <div class="text">
                <h1>Perfect Dream House For You</h1>
                <p>Choose your Favourite Furniture</p>
                <button>Shop Now</button>
            </div>
        </div>
        <div class="category">
            <button>All</button>
            <button>Chair</button>
            <button>Bed</button>
            <button>Table</button>
            <button>Sofa</button>
        </div>
    <h2>New Arrival</h2>

<?php
if(isset($_GET['search']) && $_GET['search'] != "")
{
    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $result = mysqli_query($conn,
    "SELECT * FROM products
    WHERE product_name LIKE '%$search%'
    OR category LIKE '%$search%'");
}
else
{
    $result = mysqli_query($conn,"SELECT * FROM products");
}
?>

<div class="product-container">

<?php
if(mysqli_num_rows($result)>0)
{
    while($row=mysqli_fetch_assoc($result))
    {
?>

<div class="product-card">
    <img src="<?php echo $row['image']; ?>" width="200">
    <h3><?php echo $row['product_name']; ?></h3>
    <p>₹<?php echo $row['price']; ?></p>
    <a href="dashsamp.php?id=<?php echo $row['id']; ?>" class="view-btn">View</a>
    <a href="addwishlist.php?id=<?php echo $row['id']; ?>">
    <button>♡ Add to Wishlist</button></a>
</div>

<?php
    }
}
else
{
    echo "<h3>No Products Found</h3>";
}
?>

</div>
</div>
<?php
$id = isset($_GET['id']) ? $_GET['id'] : 1;
$result = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$product = mysqli_fetch_assoc($result);
?>
<div class="right">
    <h2>Product Details</h2>
    <img src="<?php echo $product['image']; ?>" width="220">
    <h3><?php echo $product['product_name']; ?></h3>
    <h2>₹<?php echo $product['price']; ?></h2>
    <p><?php echo $product['description']; ?></p><br>
    <h4>About this item</h4>
    <p>Room Type:<?php echo $product['room_type'];?></p>
    <p>Category:<?php echo $product['category'];?></p>
    <p>Material:<?php echo $product['material'];?></p>
    <p>Room Size:<?php echo $product['roomsize'];?></p>
    <p>Color:<?php echo $product['color'];?></p>
    <a href="addcart.php?id=<?php echo $product['id'];?>">
    <button>Add to Cart</button></a>
    <button type="submit" class="buy-btn">Buy Now</button>
</div>
</div>
</body>
</html>
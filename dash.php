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
            <a href="main.php" class="home-arrow"><--</a>
        </div>
            <h2>FurniSmart</h2>
        <ul>
            <li class="active"><a href="#">Home</a></li>
            <li><a href="profile.php">Profile</a></li>
            <li><a href="recom.php">Recommendation</a></li>
            <li><a href="cart.php">My Cart</li>
            <li><a href="#">Orders</a></li>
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
    <div class="product-container">
        
        <?php
        $result = mysqli_query($conn, "SELECT * FROM products");
        while($row = mysqli_fetch_assoc($result))
        {
        ?>
        <div class="product-card">
        <img src="<?php echo $row['image']; ?>" width="200">
        <h3><?php echo $row['product_name']; ?></h3>
        <p>₹<?php echo $row['price']; ?></p>
        <a href="dash.php?id=<?php echo $row['id']; ?>" class="view-btn">View</a>
        </div>
        <?php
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
    <p><?php echo $product['description']; ?></p>
    <a href="addcart.php?id=<?php echo $product['id'];?>">
    <button>Add to Cart</button></a>
</div>
</div>
</body>
</html>
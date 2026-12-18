
<?php
session_start();
include("db.php");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>FurniSmart</title>
<link rel="stylesheet" href="main.css">
<script>
    function loadPage(page)
    {
    var xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function()
    {
        if(this.readyState == 4 && this.status == 200)
        {
            document.getElementById("content").innerHTML = this.responseText;
        }
    };

    xhttp.open("GET", page, true);
    xhttp.send();

    // Home page-na banner show
    if(page == "main.php")
    {
        document.getElementById("banner").style.display = "block";
    }
    else
    {
        document.getElementById("banner").style.display = "none";
    }
    }
function scrollProducts(direction)
{
    const container = document.getElementById("products");
    container.scrollBy({
        left: direction * 320,
        behavior: "smooth"
    });
}
</script>
</head>

<body>
    
<header class="header">
<div class="top-nav">
    <div class="logo">FurniSmart</div>
    <div class="welcome">
        <?php
    if(isset($_SESSION['user']))
    { 
     echo "😍 Welcome," .$_SESSION['fullname'];
     }
     ?>
     </div>
</div>
<nav class="menu">
    <ul>
       <li> <a href="main.php">Home</a></li>
        <li><a href="#" onclick="loadPage('viewproducts.php');return false;">View Products</a></li>
        <li><a href="#" onclick="loadPage('recom.php'); return false;">Furniture Finder</a></li>
        <li><a href="#" onclick="loadPage('categories.php');return false;">Categories</a></li>
        <?php if(isset($_SESSION['user']))
        {
            ?>
            <li><a href="#" onclick="loadPage('cartdummy.php');return false;">🛒Cart</a></li>
            <li><a href="#" onclick="loadPage('myorders.php');return false;">🛍️Orders</a></li>
            <li><a href="profile.php">Profile</a></li>
            <li><a href="logout.php">Logout</a></li>
        <?php }
        else
        {?>
        <li><a href="#" onclick="loadPage('dummy.php');return false;">About Us</a></li>
        <li><a href="#" onclick="loadPage('contact.php');return false;">Contact</a></li>
        <li><a href="loginphp.php">Login</a></li>
        <li><a href="mainregister.php">Register</a></li>
        <?php
        }
        ?>
     </ul>
</nav>
</header>
<section class="banner" id="banner">
    <div class="overlay">
        <h1>Find the Perfect Furniture</h1>
        <h2>For Your Space</h2>
        <p>Smart Suggestions, Stylish Living.</p>
        <a href="viewproducts.php" class="btn">Shop Now</a>
    </div>
</section>
</div>
<div id="content">
<h2 class="title">Products</h2>
<div class="product-wrapper">
    <button class="arrow left" onclick="scrollProducts(-1)">❮</button>
    <div class="product-container" id="products">
        <?php
$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);
while($row = mysqli_fetch_assoc($result))
{
?>
        <div class="product-card">
            <img src="<?php echo $row['image']; ?>" alt="">
            <h3><?php echo $row['product_name']; ?></h3>
            <p>₹<?php echo $row['price']; ?></p>
            <a href="product_details.php?id=<?php echo $row['id']; ?>">
    <button class="view-btn">View Details</button>
</a>
        </div>

        <?php
        }
        ?>
    </div>
    <button class="arrow right" onclick="scrollProducts(1)">❯</button>

</div>
<section class="features">
<h2>Our Features</h2>
<div class="feature-container">
<div class="box">
<h3>Smart Recommendation</h3>
<p>Furniture suggestions based on room and budget.</p>
</div>

<div class="box">
<h3>Wide Collection</h3>
<p>Latest furniture collection.</p>
</div>

<div class="box">
<h3>Best Quality</h3>
<p>Premium quality products.</p>
</div>
<div class="box">
<h3>Easy Shopping</h3>
<p>Simple shopping experience.</p>
</div>
</div>
</section>
<footer>
<p>© 2026 FurniSmart | Smart Furniture Recommendation Platform</p>
</footer>
</body>
</html>
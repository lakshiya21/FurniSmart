<?php
include("db.php");
$id = (int)$_GET['id'];
$result = mysqli_query($conn,"SELECT * FROM products WHERE id='$id'");
$product = mysqli_fetch_assoc($result);
?>

<html>
<head>
    <title><?php echo $product['name']; ?></title>
<style>
    *
    {
        margin:0;
        padding:0;
        font-family:Verdana;
    }
    .product-details{
    width:90%;
    margin:40px auto;
    display:flex;
    gap:40px;
    align-items:center;
}
.left img{
    width:420px;
    height:320px;
    object-fit:cover;
    border-radius:12px;
}
.right{
    flex:1;
}
.right h2{
    font-size:34px;
    margin-bottom:10px;
}
.right p{
    color:#555;
    line-height:28px;
    margin:20px 0;
}
.cart-btn,
.buy-btn{
    padding:14px 30px;
    border:none;
    color:#fff;
    font-size:17px;
    border-radius:8px;
    cursor:pointer;
    margin-right:15px;
}
.cart-btn{
    background:#2e7d32;
}
.buy-btn{
    background:#c62828;
}
.cart-btn:hover{
    background:#1b5e20;
}
.buy-btn:hover{
    background:#8e0000;
}
</style>
</head>
<body>
<div class="product-details">
    <div class="left">
        <img src="<?php echo $product['image']; ?>">
    </div>
    <div class="right">
        <h2><?php echo $product['product_name']; ?></h2>
        <h3 style="color:green;">
            ₹<?php echo $product['price']; ?>
        </h3>
        <p><?php echo $product['description']; ?></p>
        <p>Category:<?php echo $product['category'];?></p>   
        <p>Room Type:<?php echo $product['room_type'];?></p> 
        <p>Color:<?php echo $product['color'];?></p>
        
        <a href="addtocart.php?id=<?php echo $product['id']; ?>">
    <button class="cart-btn">🛒Add to Cart</button>
</a>
        <a href="billing.php?product_id=<?php echo $product['id']; ?>
        &product_name=<?php echo urlencode($product['product_name']); ?>&price=<?php echo $product['price']; ?>"
   class="buy-btn">
   >>Buy Now
</a>
    </div>
</div>
</body>
</html>
<?php
session_start();
include("db.php");

$user_id = $_SESSION['user'];

$sql = "SELECT cart.id AS cart_id,
               cart.quantity,
               products.*
        FROM cart
        JOIN products
        ON cart.product_id = products.id
        WHERE cart.user_id='$user_id'";

$result = mysqli_query($conn, $sql);
?>

<html>
<head>
<title>My Cart</title>
<style>
body{
    font-family:Arial;
    background:#f5f5f5;
    margin:0;
    padding:0;
}
.container{
    width:70%;
    margin:30px auto;
}
h2{
    color:#333;
}
.cart-box{
    display:flex;
    align-items:center;
    background:#fff;
    padding:15px;
    margin-bottom:15px;
    border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,0.2);
}
.cart-box img{
    width:120px;
    height:120px;
    border-radius:10px;
    object-fit:cover;
}
.details{
    margin-left:20px;
    flex:1;
}
.details h3{
    margin:0 0 10px;
}
.price{
    color:green;
    font-size:18px;
    font-weight:bold;
}
/* Quantity */
.quantity-box{
    display:flex;
    align-items:center;
    gap:10px;
    margin:12px 0;
}
.quantity-box > span{
    font-size:16px;
}
.qty-control{
    display:flex;
    align-items:center;
    width:120px;
    height:36px;
    border:1px solid #ddd;
    border-radius:8px;
    overflow:hidden;
    background:white;
}
.qty-control button{
    width:36px;
    height:36px;
    padding:0;
    margin:0;
    border:none;
    background:white;
    font-size:20px;
    cursor:pointer;
}

.qty-control button:hover{
    background:#f2f2f2;
}

.qty-control input{
    width:48px;
    height:36px;
    padding:0;
    margin:0;
    border:none;
    text-align:center;
    font-size:16px;
    outline:none;
}

/* Buttons */
.buy{
    background:green;
    color:white;
    padding:10px 18px;
    text-decoration:none;
    border-radius:5px;
    margin-right:10px;
}

.remove{
    background:red;
    color:white;
    padding:10px 18px;
    text-decoration:none;
    border-radius:5px;
}

.total{
    background:white;
    padding:15px;
    border-radius:10px;
    text-align:right;
    font-size:22px;
    font-weight:bold;
}

.empty{
    background:white;
    padding:20px;
    text-align:center;
    border-radius:10px;
    font-size:20px;
}
</style>

<script>

function increaseQty(button)
{
    let box = button.closest(".cart-box");
    let qtyInput = box.querySelector(".quantity");
    let price = parseFloat(box.dataset.price);
    let qty = parseInt(qtyInput.value);
    qty = qty + 1;
    qtyInput.value = qty;
    updateSubtotal(box, price, qty);
}
function decreaseQty(button)
{
    let box = button.closest(".cart-box");
    let qtyInput = box.querySelector(".quantity");
    let price = parseFloat(box.dataset.price);
    let qty = parseInt(qtyInput.value);
    if(qty > 1)
    {
        qty = qty - 1;
        qtyInput.value = qty;
        updateSubtotal(box, price, qty);
    }
}
function updateSubtotal(box, price, qty)
{
    let subtotal = price * qty;
    box.querySelector(".subtotal").innerText = subtotal;
    updateGrandTotal();
}
function updateGrandTotal()
{
    let boxes = document.querySelectorAll(".cart-box");
    let grandTotal = 0;
    boxes.forEach(function(box)
    {
        let price = parseFloat(box.dataset.price);
        let qty = parseInt(box.querySelector(".quantity").value);
        grandTotal = grandTotal + (price * qty);
    });
    document.getElementById("grandTotal").innerText = grandTotal;
}
</script>
</head>
<body>
<div class="container">
<h2>🛒 My Cart</h2>
<?php
$total = 0;
if(mysqli_num_rows($result) > 0)
{
    while($row = mysqli_fetch_assoc($result))
    {
        $sub = $row['price'] * $row['quantity'];
        $total += $sub;
?>
<div class="cart-box" data-price="<?php echo $row['price']; ?>">
<img src="<?php echo $row['image']; ?>">
<div class="details">
<h3>
<?php echo $row['product_name']; ?>
</h3>
<p>
<b>Price :</b>
₹<?php echo $row['price']; ?>
</p>
<!-- Quantity -->

<div class="quantity-box">
<span>Qty</span>
<div class="qty-control">
<button type="button"
onclick="decreaseQty(this)">
−
</button>
<input
type="text"
class="quantity"
value="<?php echo $row['quantity']; ?>"
readonly
>
<button type="button"
onclick="increaseQty(this)">
+
</button>
</div>
</div>
<!-- Subtotal -->
<p class="price">
Subtotal : ₹<span class="subtotal">
<?php echo $sub; ?>
</span>
</p>
</div>
<a class="buy"
href="buynow.php?product_id=<?php echo $row['id']; ?>&product_name=<?php echo urlencode($row['product_name']); ?>&price=<?php echo $row['price']; ?>">
Buy Now
</a>
<a class="remove"
href="removecart.php?id=<?php echo $row['cart_id']; ?>"
onclick="return confirm('Remove this item?');">
Remove
</a>
</div>
<?php
    }
?>
<div class="total">
Grand Total : ₹<span id="grandTotal">
<?php echo $total; ?>
</span>
</div>
<?php
}
else
{
?>
<div class="empty">
Your Cart is Empty.
</div>
<?php
}
?>
</div>
</body>
</html>
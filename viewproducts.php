<?php
include("db.php");
?>

<style>
.page-title{
    text-align:center;
    margin:20px 0;
}

.products{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:30px;
}

.product-card:hover{
    transform:translateY(-5px);
}
.product-card h3{
    margin:10px 0;
    font-size:18px;
}
.product-card p{
    color:brown;
    font-size:18px;
    font-weight:bold;
    margin-bottom:10px;
}
.product-card button{
    background:brown;
    color:white;
    border:none;
    padding:10px 20px;
    border-radius:5px;
    cursor:pointer;
}
.product-card button:hover{
    background:#5a2d0c;
}
</style>
<h1 class="page-title">Products</h1>
<div class="products">
<?php
$sql=mysqli_query($conn,"SELECT * FROM products");
while($row=mysqli_fetch_assoc($sql))
{
?>
<div class="product-card">
    <img src="<?php echo $row['image']; ?>">
    <h3><?php echo $row['product_name']; ?></h3>
    <p>₹<?php echo $row['price']; ?></p>
    
    <a href="product_details.php?id=<?php echo $row['id']; ?>">
        <button class="view-btn">View Details</button>
    </a>
</div>
<?php } ?>
</div>
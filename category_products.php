<?php
include("db.php");

if(isset($_GET['id']))
{
    $category_id = (int)$_GET['id'];

    $category = mysqli_query($conn, "SELECT * FROM categories WHERE id='$category_id'");
    $cat = mysqli_fetch_assoc($category);

    $products = mysqli_query($conn, "SELECT * FROM products WHERE category_id='$category_id'");
}
?>

<html>
<head>
    <title><?php echo $cat['category_name']; ?></title>
    <style>
    .products
    {
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:30px;
    }
    .product-card{
    width:260px;
    min-width:260px;
    height:340px;
    background:#fff;
    border-radius:15px;
    padding:15px;
    text-align:center;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
    flex-shrink:0;
    }
    .product-card:hover{
    transform:translateY(-5px);
    }
    .product-card img
    {
    width:100%;
    height:220px;
    object-fit:cover;   
    border-radius:10px;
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
</head>
<body>

<h2><?php echo $cat['category_name']; ?></h2>

<div class="products">

<?php
if(mysqli_num_rows($products)>0)
{
    while($row=mysqli_fetch_assoc($products))
    {
?>
    <div class="product-card">
        <img src="<?php echo $row['image']; ?>" width="200" height="180">
        <h3><?php echo $row['product_name']; ?></h3>
        <p>₹<?php echo $row['price']; ?></p>
        <a href="product_details.php?id=<?php echo $row['id']; ?>">
            <button>View Details</button>
        </a>
    </div>
<?php
    }
}
else
{
    echo "<h3>No Products Available</h3>";
}
?>
</div>
</body>
</html>
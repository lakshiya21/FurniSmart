<div class="categories-container">
<?php
include("db.php");
$sql="SELECT * FROM categories";
$result=mysqli_query($conn,$sql);
while($row=mysqli_fetch_assoc($result))
{
?>
<style>
    .categories-container{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:30px;
    padding:20px;
}
.category-link{
    text-decoration:none;
}
.category-box{
    width:240px;
    background:#fff;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 4px 12px rgba(0,0,0,.2);
    transition:.3s;
}
.category-box:hover{
    transform:translateY(-8px);
}
.category-box img{
    width:100%;
    height:180px;
    object-fit:cover;
}
.category-box h3{
    text-align:center;
    padding:15px;
    color:#8B5A2B;
}
</style>
<a href="category_products.php?id=<?php echo $row['id']; ?>" class="category-link">
<div class="category-box">
<img src="<?php echo $row['category_image']; ?>">
<h3><?php echo $row['category_name']; ?></h3>
</div>
</a>
<?php
}
?>
</div>
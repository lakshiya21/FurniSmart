<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Furniture Recommendation</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#f5f5f5;
}

.header{
    background:#8B5A2B;
    color:white;
    padding:18px;
    text-align:center;
    font-size:28px;
    font-weight:bold;
}

.container{
    width:90%;
    max-width:1100px;
    margin:40px auto;
    display:flex;
    gap:30px;
}

.form-box{
    width:40%;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.2);
}

.result-box{
    width:60%;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.2);
}

h2{
    margin-bottom:20px;
    color:#8B5A2B;
}

label{
    font-weight:bold;
}

input,select{
    width:100%;
    padding:12px;
    margin-top:8px;
    margin-bottom:18px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    width:100%;
    padding:13px;
    background:#8B5A2B;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#6d4421;
}

.card{
    border:1px solid #ddd;
    padding:15px;
    margin-bottom:20px;
    border-radius:8px;
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
    border-radius:8px;
}

.card h3{
    margin-top:15px;
    color:#8B5A2B;
}

.card p{
    margin-top:8px;
    line-height:24px;
}
</style>
</head>
<body>
<div class="header">
FurniSmart Furniture Recommendation
</div>
<div class="container">
<div class="form-box">
<h2>User Details</h2>
<form method="POST">

<label>Name</label>
<input type="text" name="name" required>

<label>Room Type</label>
<select name="room" required>
<option value="">Select</option>
<option>Living Room</option>
<option>Bedroom</option>
<option>Dining Room</option>
<option>Office</option>
</select>
<label>Category</label>
<select name="category" required>
    <option value="">Select Category</option>
    <option>Chair</option>
    <option>Sofa</option>
    <option>Bed</option>
    <option>Table</option>
</select>
<label>Budget</label>
<select name="budget" required>
<option value="">Select</option>
<option value="10000">Below 10000</option>
<option value="20000">10000 - 20000</option>
<option value="30000">20000 - 30000</option>
<option value="50000">Above 30000</option>
</select>
<label>Material</label>
<select name="material" required>
<option>Wood</option>
<option>Metal</option>
<option>Glass</option>
</select>

<label>State</label>
<select name="state"required >
    <option>-----SELECT STATE----</option>
    <option>Tamil Nadu</option>
    <option>Andhra Pradesh</option>
    <option>Kerala</option>
    <option>Karnataka</option>
</select>
<button type="submit" name="recommend">
Recommend Furniture
</button>

</form>

</div>

<div class="result-box">

<h2>Recommended Furniture</h2>
<?php
include("db.php");
$category = $_POST['category'];
$room = $_POST['room'];
$budget = $_POST['budget'];

$sql = "SELECT * FROM products
        WHERE category='$category'
        AND room_type='$room'
        AND price <= '$budget'
        ORDER BY price ASC";

$result = mysqli_query($conn,$sql);
?>
<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){
?>

<div class="product">

<img src="<?php echo $row['image']; ?>">

<h3><?php echo $row['product_name']; ?></h3>

<p>Category : <?php echo $row['category']; ?></p>

<p>Room : <?php echo $row['room_type']; ?></p>

<p>₹<?php echo $row['price']; ?></p>

<p><?php echo $row['description']; ?></p>

</div>

<?php
}
}
else{
    echo "<h3>No Products Found</h3>";
}
?>

</div>
</body>
</html>
<?php
session_start();
include("db.php");
?>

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

.container{
    width:90%;
    max-width:1200px;
    margin:30px auto;
    display:flex;
    gap:30px;
}
.form-box{
    width:35%;
    background:#fff;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.2);

}
.result-box{
    width:65%;
    background:#fff;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.2);
    overflow-y:auto;
}
h2{
    margin-bottom:20px;
    color:#8B5A2B;
}
label{
    font-weight:bold;}
input,select{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
    border:1px solid black;
    border-radius:5px;
}
button{
    width:100%;
    padding:12px;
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
    border-radius:10px;
    padding:15px;
    margin-bottom:20px;
}
.card img{
    width:100%;
    height:200px;
    object-fit:cover;
    border-radius:8px;
}
.card h3{
    color:#8B5A2B;
    margin:10px 0;
}
.card p{
    margin:5px 0;
}
</style>
</head>
<body>
<h2>FurniSmart Furniture Finder</h2>
<div class="container">
<!-- LEFT SIDE FORM -->
<div class="form-box">
<h2>User Details</h2>
<form method="POST" action="recommend.php">

<label>Name</label>
<input type="text" name="name" required>

<label>Category</label>
<select name="category" required>
<option value="">Select</option>
<option>Bed</option>
<option>Chair</option>
<option>Sofa</option>
<option>Table</option>
</select>

<label>Room Type</label>
<select name="room" required>
<option value="">Select</option>
<option>Living Room</option>
<option>Bedroom</option>
<option>Dining Room</option>
<option>Office</option>
</select>

<label>Budget</label>
<select name="budget" required>
<option value="">Select</option>
<option value="10000">Below ₹10000</option>
<option value="20000">₹10000 - ₹20000</option>
<option value="30000">₹20000 - ₹30000</option>
<option value="50000">Above ₹30000</option>
</select>

<label>Room Size</label>
<select name="roomsize" required>
    <option value="">Select Room Size</option>
    <option value="small">Small(Below 100sq.ft)</option>
    <option value="medium">Medium(100s-200 sq.ft)</option>
    <option value="large">Large(Above 200sq.ft)</option>
</select>
<button type="submit" name="recommend">
Recommend Furniture
</button>
</form>
</div>
<!-- RIGHT SIDE RESULT -->
<div class="result-box">
<h2>Recommended Furniture</h2>
<?php
if(isset($_POST['recommend']))
{
$category=$_POST['category'];
$room=$_POST['room'];
$budget=$_POST['budget'];
$roomsize=$_POST['roomsize'];

$sql="SELECT * FROM products
WHERE category='$category'
AND room_type='$room'
AND roomsize='$roomsize'
AND price<='$budget'
ORDER BY price ASC";

$result = mysqli_query($conn, $sql);
if(mysqli_num_rows($result)>0)
{
while($row=mysqli_fetch_assoc($result))
{
?>
<div class="card">
<img src="image/<?php echo $row['image']; ?>">
<h3><?php echo $row['product_name']; ?></h3>
<p><b>Category :</b> <?php echo $row['category']; ?></p>
<p><b>Room :</b> <?php echo $row['room_type']; ?></p>
<p><b>Material :</b> <?php echo $row['material']; ?></p>
<p><b>Price :</b> ₹<?php echo $row['price']; ?></p>
<p><?php echo $row['description']; ?></p>
</div>
<?php
}
}
else
{echo "<h3>No Furniture Found</h3>";}
}
?>
</div>
</div>
</body>
</html>
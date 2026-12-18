<?php
session_start();
include("db.php");
if(isset($_POST['submit']))
{ 
    
    $name=mysqli_real_escape_string($conn,$_POST['name']);
    $rating=mysqli_real_escape_string($conn,$_POST['rating']);
    $message=mysqli_real_escape_string($conn,$_POST['message']);
    

    $sql="INSERT INTO feedback(name,rating,message) 
    VALUES('$name','$rating','$message')";

    if(mysqli_query($conn,$sql))
    {
    echo "<script>alert('Feedback Submitted Successfully!');</script>";
    }
}
?>

<html>
<head>
<title>Feedback - FurniSmart</title>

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
    width:500px;
    margin:50px auto;
    background:#fff;
    padding:35px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

h1{
    text-align:center;
    color:#6d4c41;
    margin-bottom:10px;
}

p{
    text-align:center;
    color:#666;
    margin-bottom:25px;
}

input, textarea, select{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:5px;
    font-size:15px;
}

textarea{
    height:120px;
    resize:none;
}

button{
    width:100%;
    padding:12px;
    background:#6d4c41;
    color:white;
    border:none;
    border-radius:5px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#4e342e;
}
</style>

</head>
<body>

<div class="container">

<h1>Feedback</h1>
<p>We value your feedback. Please share your experience.</p>

<form action="" method="post">

<input type="text" name="name" placeholder="Enter Your Name" required>

<input type="email" name="email" placeholder="Enter Your Email" required>

<select name="rating" required>
    <option value="">Rate Our Website</option>
    <option value="5" >⭐⭐⭐⭐⭐ Excellent</option>
    <option value="4">⭐⭐⭐⭐ Good</option>
    <option value="3">⭐⭐⭐ Average</option>
    <option value="2">⭐⭐ Poor</option>
    <option value="1" >⭐ Very Poor</option>
</select>

<textarea name="message" placeholder="Write your feedback here..." required></textarea>

<button type="submit" name="submit">Submit Feedback</button>

<p style="margin-top:40px;margin-right:300px;"><a href="main.php"><--Back to Home</a></p>

</form>

</div>

</body>
</html>
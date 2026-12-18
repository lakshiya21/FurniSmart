<?php
session_start();

include("db.php");

if (!isset($_SESSION['user'])) {
    header("Location: login1.php");
    exit();
}
$id = $_SESSION['user'];

$query = "SELECT * FROM users WHERE id='$id'";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0){
    echo "User not found";
    exit();
}
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>
<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}
body{
    background:#f2f2f2;
}
.container{
    width:900px;
    margin:40px auto;
    display:flex;
    background:#fff;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 0 15px rgba(0,0,0,.2);
}
.left{
    width:35%;
    background:#2c3e50;
    color:white;
    text-align:center;
    padding:40px 20px;
}
.left img{
    width:140px;
    height:140px;
    border-radius:50%;
    border:4px solid white;
}
.left h2{
    margin-top:20px;
}
.left p{
    margin-top:10px;
}
.right{
    width:65%;
    padding:40px;
}
.right h1{
    margin-bottom:30px;
    color:#333;
}
table{
    width:100%;
    border-collapse:collapse;
}
table td{
    padding:15px;
    border-bottom:1px solid #ddd;
    font-size:17px;
}
.title{
    font-weight:bold;
    width:180px;
}
.buttons{
    margin-top:30px;
}
.buttons a{
    text-decoration:none;
    padding:12px 20px;
    margin-right:10px;
    border-radius:6px;
    color:white;
}
.edit{
    background:#3498db;
}
.edit:hover
{
    background:brown;
}
.home{
    background:#27ae60;
}
.logout{
    background:#e74c3c;
}
</style>
</head>
<body>
<div class="container">
<div class="left">
<img src="image/laks.png" alt="Profile">
<h2><?php echo $user['fullname']; ?></h2>
<p>FurniSmart User</p>
</div>
<div class="right">
<h1>My Profile</h1>
<table>
<tr>
<td class="title">User ID</td>
<td><?php echo $user['id']; ?></td>
</tr>
<tr>
<td class="title">Full Name</td>
<td><?php echo $user['fullname']; ?></td>
</tr>

<tr>
<td class="title">Email</td>
<td><?php echo $user['email']; ?></td>
</tr>
<tr>
<td class="title">Mobile</td>
<td><?php echo !empty($user['phone']) ? $user['phone'] : "Not Added"; ?></td>
</tr>
</table>
<div class="buttons">
<a href="main.php" class="home">Back to Home</a>
<a href="logout.php" class="logout">Logout</a>
</div>
</div>
</div>
</body>
</html>
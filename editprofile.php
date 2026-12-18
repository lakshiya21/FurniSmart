<?php
session_start();
include("db.php");

$id = $_SESSION['user'];

$result = mysqli_query($conn,"SELECT * FROM users WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    mysqli_query($conn,"UPDATE users SET
        fullname='$name',
        email='$email',
        phone='$phone'
        WHERE id='$id'");

    $_SESSION['fullname'] = $name;

    header("Location: profile.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <style>
        *{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#f5f5f5;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.container{
    width:400px;
    background:#fff;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 15px rgba(0,0,0,0.2);
}

.container h2{
    text-align:center;
    margin-bottom:20px;
    color:brown;
}

label{
    font-size:15px;
    font-weight:bold;
    color:#555;
}

input{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
    border:1px solid black;
    border-radius:5px;
    font-size:15px;
}

.btn{
width:120px;
padding:10px;
    text-align:center;
    margin-top:15px;
    margin-left:90px;
    text-decoration:none;
    background:brown;
    color:white;
}

.btn:hover{
    color:white;
    background:brown;
}
</style>
</head>
<body>
<div class="container">
<h2>Edit Profile</h2>

<form method="post">

    <label>Name</label><br>
    <input type="text" name="name" value="<?php echo $row['fullname']; ?>" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br><br>

    <label>Phone</label><br>
    <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required><br><br>

    <input type="submit" name="update" value="Update" class="btn">
</div>
</body>
</html>
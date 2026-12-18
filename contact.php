<?php
include("db.php");
session_start();
$message=" ";
if(isset($_POST['send']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    mysqli_query($conn,"INSERT INTO contact(name,email,subject,message)
    VALUES('$name','$email','$subject','$message')");
    echo "<script>alert('Message Sent Successfully');</script>";
}
?>

<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - FurniSmart</title>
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
    width:80%;
    max-width:900px;
    margin:50px auto;
    background:#fff;
    padding:40px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}
h1{
    text-align:center;
    color:#6d4c41;
    margin-bottom:15px;
}
p{
    text-align:center;
    color:#555;
    margin-bottom:30px;
}
.contact-box{
    display:flex;
    justify-content:space-between;
    gap:30px;
}
.info{
    width:40%;
}
.info h3{
    color:#6d4c41;
    margin-bottom:15px;
}
.info p{
    text-align:left;
    margin:10px 0;
    color:#444;
}
.form{
    width:60%;
}
.form input,
.form textarea{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:5px;
    font-size:15px;
}
.form textarea{
    resize:none;
    height:120px;
}
.form button{
    background:#6d4c41;
    color:#fff;
    border:none;
    padding:12px 25px;
    border-radius:5px;
    cursor:pointer;
    font-size:16px;
}
.form button:hover{
    background:#4e342e;
}
</style>
</head>
<body>
<?php
if($message!="")
{
    echo "<p style='color:green;
    text-align:center;
    font-size:18px;
    font-weight:bold;
    margin-bottom:20px;'>
    $message
    </p>";
}
?>
<div class="container">
<h1>Contact Us</h1>
<p>Have any questions? We'd love to hear from you.</p>
<div class="contact-box">
<div class="info">
<h3>Contact Information</h3>
<p><strong>📍 Address:</strong><br>
123 Furniture Street,<br>
Chennai, Tamil Nadu.</p>
<p><strong>📞 Phone:</strong><br>
+91 98765 43210</p>
<p><strong>📧 Email:</strong><br>
support@furnismart.com</p>
</div>
<div class="form">
<form action="" method="post">
<input type="text" name="name" placeholder="Your Name" required>
<input type="email" name="email" placeholder="Your Email" required>
<input type="text" name="subject" placeholder="Subject" required>
<textarea name="message" placeholder="Your Message" required></textarea>
<button type="submit" name="send">Send Message</button>
<p style="margin-top:40px;margin-right:300px;"><a href="main.php"><--Back to Home</a></p>
</form>
</div>
</div>
</div>
</body>
</html>
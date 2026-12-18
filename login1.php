<?php
session_start();

if(isset($_SESSION['error']))
{
    echo "<div class='error'>".$_SESSION['error']."</div>";
    unset($_SESSION['error']);
}
?>

<html>
<head>
    <title>Login Page</title>
    <link rel="stylesheet" href="login1.css">
</head>
<body>

<div class="container">
    <div class="login-box">
        <h1>Welcome Back</h1>
        <p>Login to continue</p>

        <form  action="loginphp.php" method="POST">
                <label>Email Address</label>
            <input type="email" name="email" placeholder="user@example.com">

            <label>Password</label>
            <input type="password" name="password" placeholder="********">

            <a href="#" class="forgot">Forgot Password?</a>

            <button type="submit" name="login">Login</button>
        </form>

        <div class="signup">
            Don't have an account?
            <a href="mainregister.php">Register</a><br><br>
            <a href="main.php">Back to Home</a>
        </div>

    </div>
</div>

</body>
</html>
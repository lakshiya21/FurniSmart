<?php
session_start();
include("db.php");
if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users 
            WHERE email='$email' AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['user'] = $row['id'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['fullname']=$row['fullname'];
        $_SESSION['role'] = $row['role'];

        // Admin
        if($row['role'] == 'admin')
        {
            header("Location: adminsamp.php");
            exit();
        }

        // User
        else
        {
            header("Location: main.php");
            exit();
        }
    }
    else
    {
        echo "<script>
                alert('Invalid Email or Password!');
                window.location='loginphp.php';
              </script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>FurniSmart - Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            background: #f5f1eb;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .login-box {
            width: 380px;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .login-box h2 {
            text-align: center;
            color: #5a3e2b;
            margin-bottom: 10px;
        }
        .login-box p {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
        }
        .login-box label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            color: #444;
        }
        .login-box input {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
            outline: none;
        }
        .login-box input:focus {
            border-color: #8b5e3c;
        }
        .login-btn {
            width: 100%;
            padding: 12px;
            background: #6b4630;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }
        .login-btn:hover {
            background: #4d3021;
        }
        .register-link {
            text-align: center;
            margin-top: 18px;
        }
        .register-link a {
            color: #6b4630;
            text-decoration: none;
            font-weight: bold;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="login-box">
    <h2>FurniSmart</h2>
    <p>Login to your account</p>
    <form method="POST" action="">
        <label>Email</label>
        <input type="email" name="email" placeholder="Enter your email" required>
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter your password" required>
        <button type="submit" name="login" class="login-btn">
            Login
        </button>
    </form>
    <div class="register-link">
        Don't have an account?
        <a href="mainregister.php">Register</a>
    </div>
</div>
</body>
</html>
<html>
    <head>
        <title>Register</title>
        <link rel="stylesheet" href="mainregister.css">
    </head>
<body>
    <form action="reg.php" method="POST">
      <div class="container">
        <h2>User Registration</h2>
        <label>Full name</label>
        <input type="text" name="fullname" placeholder="Enter your name"required><br><br>
        <label>Mobile Number</label>
        <input type="number" name="phone"  placeholder="Enter Mobile Number" required>
        <label>Email</label>
        <input type="email" name="email" placeholder="Enter your Email"required><br><br>
        <label>Password</label>
        <input type="password" name="password" placeholder="password" required><br><br>
        <button type="submit" name="register">Register</button>
        <p>Already Have an Account?<a href="loginphp.php">Login</a></p>
    </div>
</form>
</body>
</html>

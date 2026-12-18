<?php
$conn = mysqli_connect("localhost", "root", "", "furnismart");

if (!$conn)
{
    die("Connection Failed: " . mysqli_connect_error());
}

if (isset($_POST['register']))
{

    $fullname = $_POST['fullname'];
    $phone=$_POST['phone'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users (fullname,phone, email, password)
            VALUES ('$fullname','$phone', '$email', '$password')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Registration Successful!');
                window.location='login1.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<?php
$conn = mysqli_connect("localhost", "root", "", "furnismart");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>
<?php
session_start();
include("db.php");

if(!isset($_SESSION['user']) || $_SESSION['role'] != 'admin')
{
    header("Location: loginphp.php");
    exit();
}

$message = "";

if(isset($_POST['add_product']))
{
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $room_type = mysqli_real_escape_string($conn, $_POST['room_type']);
    $material = mysqli_real_escape_string($conn, $_POST['material']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $roomsize = mysqli_real_escape_string($conn, $_POST['roomsize']);
    $color = mysqli_real_escape_string($conn, $_POST['color']);
    $category_id = intval($_POST['category_id']);

    /* IMAGE */

    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];

    $upload_folder = "uploads/";

    if(!is_dir($upload_folder))
    {
        mkdir($upload_folder, 0777, true);
    }

    $image_name = time() . "_" . basename($image);
    $image_path = $upload_folder . $image_name;

    if(move_uploaded_file($tmp_name, $image_path))
    {
        $sql = "INSERT INTO products
        (
            product_name,
            category,
            room_type,
            material,
            price,
            image,
            description,
            roomsize,
            color,
            category_id
        )
        VALUES
        (
            '$product_name',
            '$category',
            '$room_type',
            '$material',
            '$price',
            '$image_name',
            '$description',
            '$roomsize',
            '$color',
            '$category_id'
        )";

        if(mysqli_query($conn, $sql))
        {
            $message = "Product added successfully!";
        }
        else
        {
            $message = "Database Error: " . mysqli_error($conn);
        }
    }
    else
    {
        $message = "Image upload failed!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Add Product - FurniSmart</title>

<style>

body
{
    margin:0;
    font-family:Arial,sans-serif;
    background:#f5f1ed;
}

.container
{
    width:600px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

h1
{
    text-align:center;
    color:#5d4037;
}

.message
{
    text-align:center;
    color:green;
    font-weight:bold;
    margin-bottom:20px;
}

.form-group
{
    margin-bottom:15px;
}

label
{
    display:block;
    margin-bottom:7px;
    font-weight:bold;
}

input,
textarea,
select
{
    width:100%;
    padding:11px;
    border:1px solid #ccc;
    border-radius:7px;
    box-sizing:border-box;
}

textarea
{
    height:90px;
    resize:none;
}

button
{
    width:100%;
    padding:13px;
    border:none;
    background:#6d4c41;
    color:white;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
}

button:hover
{
    background:#4e342e;
}

.back
{
    display:block;
    text-align:center;
    margin-top:15px;
    color:#6d4c41;
    text-decoration:none;
}

</style>

</head>

<body>

<div class="container">

<h1>Add New Product</h1>

<?php
if($message != "")
{
    echo "<div class='message'>$message</div>";
}
?>

<form method="POST" enctype="multipart/form-data">

    <div class="form-group">
        <label>Product Name</label>
        <input type="text" name="product_name" required>
    </div>

    <div class="form-group">
        <label>Category</label>

        <select name="category" required>

            <option value="">Select Category</option>

            <option value="Sofa">Sofa</option>
            <option value="Bed">Bed</option>
            <option value="Chair">Chair</option>
            <option value="Table">Table</option>
            <option value="Wardrobe">Wardrobe</option>

        </select>

    </div>

    <div class="form-group">

        <label>Room Type</label>

        <select name="room_type" required>

            <option value="">Select Room Type</option>

            <option value="Living Room">Living Room</option>
            <option value="Bedroom">Bedroom</option>
            <option value="Dining Room">Dining Room</option>
            <option value="Study Room">Study Room</option>

        </select>

    </div>

    <div class="form-group">

        <label>Material</label>

        <input type="text" name="material" required>

    </div>

    <div class="form-group">

        <label>Price</label>

        <input type="text" name="price" required>

    </div>

    <div class="form-group">

        <label>Description</label>

        <textarea name="description" required></textarea>

    </div>

    <div class="form-group">

        <label>Room Size</label>

        <select name="roomsize" required>

            <option value="">Select Room Size</option>

            <option value="Small">Small</option>
            <option value="Medium">Medium</option>
            <option value="Large">Large</option>

        </select>

    </div>

    <div class="form-group">

        <label>Color</label>

        <input type="text" name="color" required>

    </div>

    <div class="form-group">

        <label>Category ID</label>

        <input type="number" name="category_id" required>

    </div>

    <div class="form-group">

        <label>Product Image</label>

        <input type="file" name="image" accept="image/*" required>

    </div>

    <button type="submit" name="add_product">
        + Add Product
    </button>

</form>

<a href="adminsamp.php" class="back">
    ← Back to Admin Dashboard
</a>

</div>

</body>

</html>
<?php
session_start();
include "db.php";

if (!isset($_SESSION['user'])) {
    header("Location: login1.php");
    exit();
}

$user_id = $_SESSION['user'];

$sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY order_id DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders - FurniSmart</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 30px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .orders {
            width: 90%;
            margin: 30px auto;
        }

        .order-box {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .order-box p {
            margin: 8px 0;
            font-size: 16px;
        }

        .status {
            color: green;
            font-weight: bold;
        }

        .no-orders {
            text-align: center;
            font-size: 18px;
            color: #777;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 18px;
            background: #333;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<a href="dashboard.php" class="back">← Back</a>

<h1>My Orders</h1>

<div class="orders">

<?php
if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {
?>

    <div class="order-box">

        <p><b>Order ID:</b>
            <?php echo $row['order_id']; ?>
        </p>

        <p><b>Product:</b>
            <?php echo htmlspecialchars($row['product_name']); ?>
        </p>

        <p><b>Price:</b>
            ₹<?php echo $row['price']; ?>
        </p>

        <p><b>Quantity:</b>
            <?php echo $row['quantity']; ?>
        </p>

        <p><b>Total:</b>
            ₹<?php echo $row['price'] * $row['quantity']; ?>
        </p>

        <p><b>Status:</b>
            <span class="status">
                <?php echo isset($row['status']) ? $row['status'] : 'Pending'; ?>
            </span>
        </p>

    </div>

<?php
    }

} else {
    echo "<p class='no-orders'>No orders found.</p>";
}
?>

</div>

</body>
</html>
<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login1.php");
    exit();
}

$order_id = $_GET['order_id'] ?? '';

if ($order_id == '') {
    die("Invalid Order ID");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>FurniSmart - Order Success</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .success-box {
            width: 450px;
            background: white;
            padding: 40px;
            text-align: center;
            border-radius: 15px;
            box-shadow: 0 0 15px #ccc;
        }

        .check {
            font-size: 60px;
            color: green;
        }

        h1 {
            color: #198754;
        }

        .order-id {
            font-size: 20px;
            font-weight: bold;
            margin: 20px 0;
        }

        .btn {
            display: inline-block;
            padding: 12px 22px;
            margin: 8px;
            text-decoration: none;
            color: white;
            background: #198754;
            border-radius: 6px;
        }

        .btn:hover {
            background: #146c43;
        }

        .home-btn {
            background: #555;
        }

        .home-btn:hover {
            background: #333;
        }
    </style>
</head>

<body>

<div class="success-box">

    <div class="check">✓</div>

    <h1>Order Placed Successfully!</h1>

    <p>Thank you for choosing FurniSmart.</p>

    <div class="order-id">
        Order ID: #<?php echo htmlspecialchars($order_id); ?>
    </div>

    <p>Your order has been successfully placed.</p>

    <a href="myorders.php" class="btn">
        View My Orders
    </a>

    <a href="main.php" class="btn home-btn">
        🏠Back to Home
    </a>

</div>

</body>
</html>
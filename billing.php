<?php
session_start();
include "db.php";

if (!isset($_SESSION['user'])) {
    header("Location: login1.php");
    exit();
}

$product_id = $_GET['product_id'] ?? '';
$product_name = $_GET['product_name'] ?? '';
$price = $_GET['price'] ?? 0;

if ($product_id == '' || $product_name == '') {
    die("Product details not found.");
}

$quantity = 1;
$delivery = 500;
$total = ($price * $quantity) + $delivery;
?>

<!DOCTYPE html>
<html>
<head>
    <title>FurniSmart - Billing</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 40px;
        }

        .billing-box {
            width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 10px #ccc;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .product-box {
            background: #f7f7f7;
            padding: 15px;
            margin-top: 20px;
            border-radius: 8px;
        }

        .total {
            font-size: 20px;
            font-weight: bold;
            margin-top: 20px;
        }

        .place-btn {
            width: 100%;
            padding: 13px;
            margin-top: 25px;
            border: none;
            background: #198754;
            color: white;
            font-size: 17px;
            border-radius: 6px;
            cursor: pointer;
        }

        .place-btn:hover {
            background: #146c43;
        }
    </style>
</head>

<body>

<div class="billing-box">

    <h2>FurniSmart Billing</h2>

    <form action="place_order.php" method="POST">

        <input type="hidden" name="product_id"
               value="<?php echo htmlspecialchars($product_id); ?>">

        <input type="hidden" name="product_name"
               value="<?php echo htmlspecialchars($product_name); ?>">

        <input type="hidden" name="price"
               value="<?php echo htmlspecialchars($price); ?>">

        <input type="hidden" name="quantity" value="1">

        <label>Customer Name</label>
        <input type="text" name="customer_name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Phone Number</label>
        <input type="text" name="phone" required>

        <label>Delivery Address</label>
        <textarea name="address" rows="4" required></textarea>

        <label>Payment Method</label>

        <select name="payment_method" required>
            <option value="">Select Payment Method</option>
            <option value="Cash on Delivery">Cash on Delivery</option>
            <option value="Online Payment">Online Payment</option>
        </select>

        <div class="product-box">

            <h3>Product Details</h3>

            <p>
                <strong>Product:</strong>
                <?php echo htmlspecialchars($product_name); ?>
            </p>

            <p>
                <strong>Price:</strong>
                ₹<?php echo number_format($price, 2); ?>
            </p>

            <p>
                <strong>Quantity:</strong> 1
            </p>

            <p>
                <strong>Delivery:</strong>
                ₹<?php echo number_format($delivery, 2); ?>
            </p>

            <div class="total">
                Total:
                ₹<?php echo number_format($total, 2); ?>
            </div>

        </div>

        <input type="hidden" name="delivery" value="<?php echo $delivery; ?>">

        <button type="submit" class="place-btn">
            Place Order
        </button>

    </form>

</div>

</body>
</html>
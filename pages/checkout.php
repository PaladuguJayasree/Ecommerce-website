<?php
session_start();
include "../includes/db.php";

if (!isset($_GET['product_id'])) {
    die("Invalid Request");
}

$product_id = $_GET['product_id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found");
}

$quantity = 1;
$total = $product['price'] * $quantity;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            text-align: center;
            padding: 40px;
        }

        .box {
            background: white;
            padding: 30px;
            width: 350px;
            margin: auto;
            border-radius: 10px;
        }

        .price {
            color: green;
            font-size: 20px;
        }

        button {
            background: blue;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            margin-top: 15px;
        }

        button:hover {
            background: darkblue;
        }
    </style>
</head>

<body>

<h2>Checkout Page</h2>

<div class="box">

    <h3><?= htmlspecialchars($product['name']); ?></h3>

    <p>Price: ₹<?= number_format($product['price'],2); ?></p>

    <p class="price">Total: ₹<?= number_format($total,2); ?></p>

    <form action="payment.php" method="POST">

        <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
        <input type="hidden" name="total" value="<?= $total; ?>">

        <button type="submit">Proceed to Payment</button>

    </form>

</div>

</body>
</html>
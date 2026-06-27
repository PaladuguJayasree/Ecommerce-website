<?php
session_start();
include "../includes/db.php";

if (!isset($_GET['product_id'])) {
    die("Invalid Product");
}

$product_id = $_GET['product_id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Buy Now</title>

    <!-- CSS FIXED HERE -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            text-align: center;
            padding: 50px;
        }

        .box {
            background: white;
            padding: 30px;
            width: 300px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }

        h2 {
            color: #333;
        }

        .price {
            font-size: 20px;
            color: green;
            margin: 10px 0;
        }

        button {
            background: green;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        button:hover {
            background: darkgreen;
        }
    </style>
</head>

<body>

<h2>Buy Now</h2>

<div class="box">

    <h3><?= htmlspecialchars($product['name']); ?></h3>

    <p class="price">
        ₹<?= number_format($product['price'], 2); ?>
    </p>

    <a href="checkout.php?product_id=<?= $product['id']; ?>">
        <button>Proceed to Checkout</button>
    </a>

</div>

</body>
</html>
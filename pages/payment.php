<?php
session_start();
include "../includes/db.php";

if (!isset($_POST['product_id'])) {
    die("Invalid Payment Request");
}

$product_id = $_POST['product_id'];
$total = $_POST['total'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>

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

        .total {
            color: green;
            font-size: 22px;
        }

        button {
            background: green;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: darkgreen;
        }
    </style>
</head>

<body>

<h2>Bill Payment</h2>

<div class="box">

    <h3><?= htmlspecialchars($product['name']); ?></h3>

    <p class="total">Total Payable: ₹<?= number_format($total,2); ?></p>

    <form action="payment_process.php" method="POST">

    <input type="hidden" name="product_id" value="<?= $product_id; ?>">
    <input type="hidden" name="total" value="<?= $total; ?>">

    <button type="submit">Pay Now</button>

</form>
</div>

</body>
</html>
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

$user_id = $_SESSION['user_id'];

/* ADD TO CART */
if (isset($_POST['add_to_cart'])) {

    $product_id = $_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

    $stmt = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    $cart_item = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($cart_item) {

        $new_quantity = $cart_item['quantity'] + $quantity;

        $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$new_quantity, $user_id, $product_id]);

    } else {

        $stmt = $conn->prepare("INSERT INTO cart(user_id, product_id, quantity) VALUES(?,?,?)");
        $stmt->execute([$user_id, $product_id, $quantity]);
    }

    header("Location: cart.php");
    exit();
}

/* REMOVE */
if (isset($_POST['remove_from_cart'])) {

    $product_id = $_POST['product_id'];

    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);

    header("Location: cart.php");
    exit();
}

/* UPDATE */
if (isset($_POST['update_quantity'])) {

    $product_id = $_POST['product_id'];
    $quantity = (int)$_POST['quantity'];

    if ($quantity > 0) {

        $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$quantity, $user_id, $product_id]);

    } else {

        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$user_id, $product_id]);
    }

    header("Location: cart.php");
    exit();
}

/* FETCH CART */
$stmt = $conn->prepare("
SELECT cart.quantity,
       products.id,
       products.name,
       products.price,
       products.image
FROM cart
JOIN products ON cart.product_id = products.id
WHERE cart.user_id = ?
");

$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_cost = 0;
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Your Cart</title>

<style>
body{
    font-family:Arial,sans-serif;
    background:#f4f4f4;
}

.container{
    width:80%;
    margin:auto;
    margin-top:30px;
}

.top-buttons{
    margin-bottom:20px;
}

.btn{
    padding:10px 15px;
    text-decoration:none;
    color:white;
    border-radius:5px;
    margin-right:10px;
}

.home-btn{background:#007bff;}
.checkout-btn{background:green;}

.cart-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:white;
    padding:15px;
    margin-bottom:15px;
    border-radius:8px;
}

.item-image{
    width:100px;
    height:100px;
    object-fit:cover;
}

.item-details{
    flex:1;
    margin-left:20px;
}

.item-name{
    font-size:20px;
    font-weight:bold;
}

.item-price{
    color:green;
    margin-top:10px;
}

.quantity{
    width:60px;
}

button{
    padding:8px 15px;
    cursor:pointer;
    margin-top:5px;
}

.total-cost{
    margin-top:20px;
    font-size:22px;
    font-weight:bold;
}
</style>

</head>

<body>

<div class="container">

<h2>Your Shopping Cart</h2>

<!-- TOP BUTTONS -->
<div class="top-buttons">
    <a href="../index.php" class="btn home-btn">🏠 Home</a>
    <a href="checkout.php" class="btn checkout-btn">🛒 Checkout</a>
</div>

<?php if(empty($cart_items)): ?>

    <h3>Your cart is empty.</h3>

<?php else: ?>

<?php foreach($cart_items as $product): 

$quantity = $product['quantity'];
$total_cost += $product['price'] * $quantity;

?>

<div class="cart-item">

    <img src="../images/<?= $product['image']; ?>" class="item-image">

    <div class="item-details">
        <div class="item-name"><?= $product['name']; ?></div>
        <div class="item-price">₹<?= $product['price']; ?> × <?= $quantity; ?></div>
    </div>

    <div class="item-actions">

        <form method="POST">
            <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
            <input type="number" name="quantity" value="<?= $quantity; ?>" min="1" class="quantity">
            <br>
            <button type="submit" name="update_quantity">Update</button>
        </form>

        <form method="POST">
            <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
            <button type="submit" name="remove_from_cart">Remove</button>
        </form>

    </div>

</div>

<?php endforeach; ?>

<div class="total-cost">
    Total Cost: ₹<?= $total_cost; ?>
</div>

<?php endif; ?>

</div>

</body>
</html>
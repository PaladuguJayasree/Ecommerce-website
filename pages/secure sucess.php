<?php
session_start();

if (!isset($_SESSION['payment_done'])) {
    header("Location: ../index.php");
    exit();
}

unset($_SESSION['payment_done']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Success</title>
</head>
<body>

<h2>Payment Successful 🎉</h2>
<p>Thank you for your purchase!</p>

<a href="../index.php">Go to Home</a>

</body>
</html>
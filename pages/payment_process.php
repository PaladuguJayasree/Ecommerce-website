<?php
session_start();

if (!isset($_POST['product_id'])) {
    header("Location: ../index.php");
    exit();
}

/* FAKE PAYMENT LOGIC (for now) */
$payment_success = true; // later replace with Razorpay/Stripe

if ($payment_success) {

    $_SESSION['payment_done'] = true;

    header("Location: success.php");
    exit();

} else {

    header("Location: ../index.php"); // go home if not paid
    exit();
}
?>
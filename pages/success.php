<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Success</title>

    <style>
        body {
            font-family: Arial;
            text-align: center;
            padding: 50px;
            background: #f4f4f4;
        }

        .box {
            background: white;
            padding: 40px;
            width: 300px;
            margin: auto;
            border-radius: 10px;
        }

        h2 {
            color: green;
        }
    </style>
</head>

<body>

<div class="box">
    <h2>Payment Successful 🎉</h2>
    <p>Thank you for your purchase!</p>
    <a href="../index.php">Go to Home</a>
</div>

</body>
</html>
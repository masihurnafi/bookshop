<?php
session_start();
include "../config/db.php";

$cart = $_SESSION['cart'] ?? [];

if(empty($cart)){
    echo "Cart empty";
    exit();
}

// simulate order success
unset($_SESSION['cart']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5 text-center">

    <div class="card p-5 shadow">

        <h2 class="text-success">Payment Successful 🎉</h2>
        <p>Your order has been placed (Dummy Payment System)</p>

        <a href="index.php" class="btn btn-primary mt-3">
            Back to Books
        </a>

    </div>

</div>

</body>
</html>
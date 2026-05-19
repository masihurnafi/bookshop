<?php
include "../config/db.php";
session_start();

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="text-center mb-4">My Cart</h2>

    <div class="card p-4">

        <?php if(empty($cart)) { ?>
            <h5 class="text-center">Cart is empty</h5>
        <?php } else { ?>

            <table class="table">
                <tr>
                    <th>Book</th>
                    <th>Price</th>
                </tr>

                <?php
                foreach($cart as $id){

                    $query = "SELECT * FROM books WHERE id='$id'";
                    $result = mysqli_query($conn, $query);
                    $book = mysqli_fetch_assoc($result);

                    $total += $book['price'];
                ?>

                <tr>
                    <td><?php echo $book['title']; ?></td>
                    <td>$<?php echo $book['price']; ?></td>
                </tr>

                <?php } ?>

                <tr>
                    <th>Total</th>
                    <th>$<?php echo $total; ?></th>
                </tr>

            </table>

            <a href="checkout.php" class="btn btn-success w-100">
                Checkout (Dummy Payment)
            </a>

        <?php } ?>

    </div>

</div>

</body>
</html>
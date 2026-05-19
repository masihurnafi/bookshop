<?php
include "../config/db.php";
include "../includes/header.php";


$query = "SELECT * FROM books ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <h2 class="text-center mb-4">Available Books</h2>

    <div class="row">

        <?php while($book = mysqli_fetch_assoc($result)) { ?>

            <div class="col-md-4 mb-4">

                <div class="card shadow">

                    <img src="../uploads/<?php echo $book['image']; ?>" 
                         class="card-img-top" 
                         style="height:250px; object-fit:cover;">

                    <div class="card-body">

                        <h5 class="card-title">
                            <?php echo $book['title']; ?>
                        </h5>

                        <p class="card-text">
                            Author: <?php echo $book['author']; ?>
                        </p>

                        <p class="text-success">
                            Price: $<?php echo $book['price']; ?>
                        </p>

                        <a href="book_details.php?id=<?php echo $book['id']; ?>" 
                           class="btn btn-primary w-100">
                            View Details
                        </a>
                        <a href="add_to_cart.php?id=<?php echo $book['id']; ?>" 
                           class="btn btn-warning w-100 mt-2">
                            Add to Cart
                        </a>
<a href="../admin/delete_book.php?id=<?php echo $book['id']; ?>"
   class="btn btn-danger w-100 mt-2">
   Delete
</a>
<a href="../admin/edit_book.php?id=<?php echo $book['id']; ?>"
   class="btn btn-secondary w-100 mt-2">
   Edit
</a>

                    </div>

                </div>

            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>
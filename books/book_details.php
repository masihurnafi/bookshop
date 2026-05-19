<?php
include "../config/db.php";

$id = $_GET['id'];

$query = "SELECT * FROM books WHERE id='$id'";
$result = mysqli_query($conn, $query);
$book = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow p-3">

                <img src="../uploads/<?php echo $book['image']; ?>" 
                     class="img-fluid mb-3">

                <h3><?php echo $book['title']; ?></h3>

                <p><b>Author:</b> <?php echo $book['author']; ?></p>

                <p><b>Description:</b> <?php echo $book['description']; ?></p>

                <h4 class="text-success">
                    $<?php echo $book['price']; ?>
                </h4>

                <a href="index.php" class="btn btn-secondary w-100 mt-2">
                    Back
                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>
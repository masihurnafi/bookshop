<?php
include "../config/db.php";
session_start();

// simple protection (optional improvement later)
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

if(isset($_POST['add_book'])){

    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    // image upload
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "../uploads/".$image);

    $query = "INSERT INTO books(title, author, price, image, description)
              VALUES('$title', '$author', '$price', '$image', '$description')";

    mysqli_query($conn, $query);

    echo "Book added successfully";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card p-4 shadow">
                <h3 class="text-center mb-3">Add Book</h3>

                <form method="POST" enctype="multipart/form-data">

                    <input type="text" name="title" class="form-control mb-2" placeholder="Book Title" required>

                    <input type="text" name="author" class="form-control mb-2" placeholder="Author" required>

                    <input type="number" name="price" class="form-control mb-2" placeholder="Price" required>

                    <textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>

                    <input type="file" name="image" class="form-control mb-3" required>

                    <button type="submit" name="add_book" class="btn btn-primary w-100">
                        Add Book
                    </button>

                </form>

            </div>

        </div>
    </div>
</div>

</body>
</html>
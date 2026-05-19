<?php
include "../config/db.php";

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM books WHERE id='$id'");
$book = mysqli_fetch_assoc($query);

if(isset($_POST['update'])){

    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    mysqli_query($conn, "
        UPDATE books 
        SET title='$title',
            author='$author',
            price='$price',
            description='$description'
        WHERE id='$id'
    ");

    header("Location: ../books/index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2>Edit Book</h2>

<form method="POST">

    <input type="text" name="title"
           value="<?php echo $book['title']; ?>"
           class="form-control mb-2">

    <input type="text" name="author"
           value="<?php echo $book['author']; ?>"
           class="form-control mb-2">

    <input type="number" name="price"
           value="<?php echo $book['price']; ?>"
           class="form-control mb-2">

    <textarea name="description"
              class="form-control mb-3"><?php echo $book['description']; ?></textarea>

    <button type="submit" name="update"
            class="btn btn-success">
        Update Book
    </button>

</form>

</body>
</html>
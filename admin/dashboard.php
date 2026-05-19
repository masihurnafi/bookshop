<?php
include "../config/db.php";
include "../includes/header.php";

// total users
$user_query = mysqli_query($conn, "SELECT * FROM users");
$total_users = mysqli_num_rows($user_query);

// total books
$book_query = mysqli_query($conn, "SELECT * FROM books");
$total_books = mysqli_num_rows($book_query);

// total logins
$login_query = mysqli_query($conn, "SELECT * FROM login_history");
$total_logins = mysqli_num_rows($login_query);
?>

<div class="container mt-5">

    <h2 class="text-center mb-4">Admin Dashboard</h2>

    <div class="row">

        <div class="col-md-4 mb-4">
            <div class="card shadow text-center p-4">
                <h3><?php echo $total_users; ?></h3>
                <p>Total Users</p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow text-center p-4">
                <h3><?php echo $total_books; ?></h3>
                <p>Total Books</p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow text-center p-4">
                <h3><?php echo $total_logins; ?></h3>
                <p>Total Logins</p>
            </div>
        </div>

    </div>

    <!-- QUICK LINKS -->

    <div class="card shadow p-4 mt-4">

        <h4 class="mb-3">Quick Actions</h4>

        <a href="add_book.php" class="btn btn-primary mb-2">
            Add Book
        </a>

        <a href="../books/index.php" class="btn btn-success mb-2">
            View Books
        </a>

        <a href="../profile/login_history.php" class="btn btn-info mb-2">
            Login History
        </a>

    </div>

</div>

<?php include "../includes/footer.php"; ?>
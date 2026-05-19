<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>BookShop</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Basic Styling -->
    <style>
        body {
            transition: 0.3s;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="/bookshop/index.php">BookShop</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="/bookshop/books/index.php">Books</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/bookshop/books/cart.php">Cart</a>
                </li>

                <?php if(isset($_SESSION['user_id'])) { ?>

                <li class="nav-item">
                    <a class="nav-link" href="/bookshop/profile/profile.php">Profile</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-danger" href="/bookshop/auth/logout.php">Logout</a>
                </li>

                <?php } else { ?>

                <li class="nav-item">
                    <a class="nav-link" href="/bookshop/auth/login.php">Login</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/bookshop/auth/register.php">Register</a>
                </li>

                <?php } ?>

            </ul>

            <!-- Theme Button -->
            <button onclick="toggleTheme()" class="btn btn-warning btn-sm">
                Theme
            </button>

        </div>
    </div>
</nav>
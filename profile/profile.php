<?php
include "../config/db.php";
include "../includes/header.php";


// if not logged in, send to login page
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// get user data
$query = "SELECT * FROM users WHERE id='$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow p-4">
                <h3 class="text-center mb-3">My Profile</h3>

                <p><strong>Name:</strong> <?php echo $user['fullname']; ?></p>
                <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
                <p><strong>Phone:</strong> <?php echo $user['phone']; ?></p>
                <p><strong>Address:</strong> <?php echo $user['address']; ?></p>

                <a href="edit_profile.php" class="btn btn-primary w-100 mb-2">Edit Profile</a>
                <a href="delete_account.php" class="btn btn-danger w-100">Delete Account</a>
                <a href="login_history.php" class="btn btn-info w-100 mb-2">
    Login History
</a>

            </div>

        </div>
    </div>
</div>

</body>
</html>
<?php
include "../config/db.php";
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// fetch current data
$query = "SELECT * FROM users WHERE id='$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// update logic
if(isset($_POST['update'])){

    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $update = "UPDATE users 
               SET fullname='$fullname', phone='$phone', address='$address'
               WHERE id='$user_id'";

    if(mysqli_query($conn, $update)){
        header("Location: profile.php");
        exit();
    } else {
        echo "Update failed";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card p-4 shadow">
                <h3 class="text-center mb-3">Edit Profile</h3>

                <form method="POST">

                    <input type="text" name="fullname" class="form-control mb-2"
                           value="<?php echo $user['fullname']; ?>" required>

                    <input type="text" name="phone" class="form-control mb-2"
                           value="<?php echo $user['phone']; ?>">

                    <textarea name="address" class="form-control mb-3"><?php echo $user['address']; ?></textarea>

                    <button type="submit" name="update" class="btn btn-success w-100">
                        Update Profile
                    </button>

                </form>

            </div>

        </div>
    </div>
</div>

</body>
</html>
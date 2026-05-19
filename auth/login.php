<?php
include "../config/db.php";
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card p-4 shadow">
                <h3 class="text-center mb-3">User Login</h3>

                <form method="POST" action="login.php">

                    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

                    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

                    <button type="submit" name="login" class="btn btn-success w-100">Login</button>

                </form>

            </div>

        </div>
    </div>
</div>

</body>
</html>
<?php
include "../config/db.php";


if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    // check user
    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){

        $user = mysqli_fetch_assoc($result);

        // verify password
        if(password_verify($password, $user['password'])){
          if($user['is_verified'] == 0){
    die("Please verify your email first.");
}
            // create session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['fullname'];
            mysqli_query($conn, "INSERT INTO login_history(user_id) VALUES('".$user['id']."')");

            header("Location: ../profile/profile.php");
            exit();

        } else {
            echo "Wrong password";
        }

    } else {
        echo "User not found";
    }
}
?>
<?php
include "../config/db.php";
include "../config/mail.php";

if(isset($_POST['register'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // check password match
    if($password != $confirm_password){
        die("Passwords do not match");
    }

    // check duplicate email
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){
        die("Email already exists");
    }

    // hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // insert user
    $query = "
        INSERT INTO users(fullname, email, password)
        VALUES('$fullname', '$email', '$hashed_password')
    ";

    if(mysqli_query($conn, $query)){

        // send verification email
        sendVerificationEmail($email);

        echo "
        <div class='alert alert-success text-center'>
            Registration successful.<br>
            Please check your Gmail to verify your account.
        </div>
        ";

    } else {

        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card p-4 shadow">

                <h3 class="text-center mb-3">
                    User Registration
                </h3>

                <form method="POST">

                    <input type="text"
                           name="fullname"
                           class="form-control mb-2"
                           placeholder="Full Name"
                           required>

                    <input type="email"
                           name="email"
                           class="form-control mb-2"
                           placeholder="Email"
                           required>

                    <input type="password"
                           name="password"
                           class="form-control mb-2"
                           placeholder="Password"
                           required>

                    <input type="password"
                           name="confirm_password"
                           class="form-control mb-3"
                           placeholder="Confirm Password"
                           required>

                    <button type="submit"
                            name="register"
                            class="btn btn-primary w-100">

                        Register

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</body>
</html>
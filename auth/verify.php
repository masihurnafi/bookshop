<?php
include "../config/db.php";

if(isset($_GET['email'])){

    $email = $_GET['email'];

    $query = "
        UPDATE users
        SET is_verified = 1
        WHERE email = '$email'
    ";

    if(mysqli_query($conn, $query)){

        echo "
        <div style='text-align:center; margin-top:100px;'>

            <h2>Email Verified Successfully ✅</h2>

            <br>

            <a href='login.php'>
                Login Now
            </a>

        </div>
        ";

    } else {

        echo "Verification failed.";
    }

} else {

    echo "Invalid verification link.";
}
?>
<?php
include "../config/db.php";
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// delete user
$query = "DELETE FROM users WHERE id='$user_id'";

if(mysqli_query($conn, $query)){
    session_destroy();
    header("Location: ../auth/register.php");
    exit();
} else {
    echo "Delete failed";
}
?>
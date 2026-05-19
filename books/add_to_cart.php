<?php
session_start();

$id = $_GET['id'];

// if cart not exists, create it
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

// add book id into cart
$_SESSION['cart'][] = $id;

// redirect back
header("Location: index.php");
exit();
?>
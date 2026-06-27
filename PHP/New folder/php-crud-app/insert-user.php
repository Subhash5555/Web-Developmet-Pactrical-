<?php
include "includes/db.php";

    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];

    $sql = "INSERT INTO users (name, email, age) VALUES ('$name', '$email', $age)";
    $res=mysqli_query($conn, $sql);
    if ($res>0) {
        header("Location: users.php");
    } else {
        header("Location: create-user.php");
    }
?>

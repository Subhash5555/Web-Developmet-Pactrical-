<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "crud_db";

$conn = mysqli_connect($servername, $username, $password, $dbname) 
    or die("Can not connect to DB");
?>
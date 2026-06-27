<?php
include "includes/db.php";
$id=$_POST['id'];
$name=$_POST['name'];
$email=$_POST['email'];
$age=$_POST['age'];

$sql="UPDATE users SET name='$name', email='$email',age=$age WHERE id=$id";
$res=mysqli_query($conn, $sql);
if($res>0)
{
    header('location:users.php');
}
else{
    header("location:edit_user.php?id=$id");
}
?>

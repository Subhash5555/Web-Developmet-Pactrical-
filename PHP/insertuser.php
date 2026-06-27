<?php
include_once('Db_connection.php');
$name=$_POST['username'];
$age=$_POST['age'];
$query="INSERT INTO user_data(name,age) VALUES('$name',$age)";
$result=mysqli_query($con,$query);
if($result>0)
{
    header('location:index.php');
}
else
{
    header('location:Create_user.php');
}
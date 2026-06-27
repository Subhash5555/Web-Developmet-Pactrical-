<?php
include "includes/header.php";
include "includes/sidebar.php";
include "includes/db.php";
$id=$_GET['id'];
$sql="SELECT * FROM users WHERE id=$id";
$res=mysqli_query($conn,$sql);
if(mysqli_num_rows($res)>0) 
{
    $user=mysqli_fetch_assoc($res);
}
else
{
    die("User not found....");
}

?>

<h2>Edit User</h2>
<form method="post" action="update-user.php" class="mt-3">
    <input type="hidden" name="id" value="<?php echo $user['name'] ?>">
    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" name="name" id="name" value="<?php echo $user['name'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" id="email" value="<?php echo $user['email'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="age" class="form-label">Age</label>
        <input type="number" name="age" id="age" value="<?php echo $user['age'] ?>" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Update User</button>
</form>

<?php include "includes/footer.php"; ?>

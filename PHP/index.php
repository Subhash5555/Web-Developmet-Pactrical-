<?php
include_once('include/heder.php');
include_once('include/Sliderbar.php');
include_once('Db_connection.php');

$query="SELECT * FROM User_data";
$result=mysqli_query($con,$query);
?>
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between">
                <h2>User List</h2>
                <a href="Create_user.php">
                    <button class="btn btn-primary">ADD NEW USER</button>
</a>
</div>
<table class="table table-hover">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>AGE</th>
        <th>Action</th>
    </tr>
    <?php while($row=mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['id'];?></td>
         <td><?php echo $row['Name'];?></td>
          <td><?php echo $row['Age'];?></td>
    </tr> 

<?php } ?>
</table>
</div>
</div>
</div>


<?php
include_once('include/footer.php');
?> 
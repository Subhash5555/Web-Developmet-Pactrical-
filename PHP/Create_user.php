<?php
include_once('include/heder.php');
include_once('include/Sliderbar.php');



?>
<div class="row">
    <div class="col-md-12">
        <div class="card p-5">
            <h2 class="card-title">New User</h2>
            <form action="insertuser.php" method="POST">
                <div class="form-group mb-2">
                    <lable class="form-label"for="Username">User Name </lable>
                    <Input type="text" name="username" id="username" class="form-control">
                </div>
                <div class="form-group mb-2">
                    <lable class="form-lable"for="age">Age</lable>
                    <input type="text"name="age" id="age" class="form-control">
                </div>
                <div class="formgroup mb-2 text-end">
                    <button type="submit" class="btn btn-success">Submit</button>

                </div>
            </form>
</div>
</div>
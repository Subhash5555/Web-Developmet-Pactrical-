<?php include "includes/header.php"; ?>
<?php include "includes/sidebar.php"; ?>

<h2>Add New User</h2>
<form method="post" action="insert-user.php" class="mt-3">
    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" name="name" id="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" id="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="age" class="form-label">Age</label>
        <input type="number" name="age" id="age" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Create User</button>
</form>

<?php include "includes/footer.php"; ?>

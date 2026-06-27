<?php include "includes/header.php"; ?>
<?php include "includes/sidebar.php"; ?>
<?php include "includes/db.php"; ?>

<div class="d-flex justify-content-between mb-3">
    <h2>Users List</h2>
    <a href="create_user.php" class="btn btn-primary">Add New User</a>
</div>

<table class="table table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Age</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM users";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0):
            while($row = mysqli_fetch_assoc($result)):
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo $row['age']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
            <td>
                <a href="edit_user.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="delete-user.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; else: ?>
        <tr><td colspan="6">No users found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include "includes/footer.php"; ?>

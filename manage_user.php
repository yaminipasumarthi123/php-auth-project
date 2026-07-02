<?php
//READ OPERATION
session_start();
include 'config.php';
if(!isset($_SESSION['user_id']))
{
    header("Location:login.php");
    exit();
}
$result=mysqli_query($conn,"SELECT *FROM users");
?>
<!DOCTYPE html>
<html>
<head><title>Manage Users</title></head>
<body>
    <h2>All Users</h2>
    <a href="register.php">➕ Add New User</a><br><br>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Actions</th>
        </tr>
        <?php while($user = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= $user['name'] ?></td>
            <td><?= $user['email'] ?></td>
            <td><?= $user['phone'] ?></td>
            <td><?= $user['address'] ?></td>
            <td>
                <a href="edit_user.php?id=<?= $user['id'] ?>">✏️ Edit</a>
                &nbsp;
                <a href="delete_user.php?id=<?= $user['id'] ?>"
                   onclick="return confirm('Are you sure you want to delete this user?')">
                   🗑️ Delete
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
    <br>
    <a href="dashboard.php">⬅️ Back to Dashboard</a>
</body>
</html>
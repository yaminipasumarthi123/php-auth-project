<?php
//Delete operation
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id   = $_GET['id'];
    $sql  = "DELETE FROM users WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: manage_user.php?msg=deleted");
        exit();
    } else {
        echo "❌ Error deleting user!";
    }
} else {
    header("Location: manage_users.php");
    exit();
}
?>
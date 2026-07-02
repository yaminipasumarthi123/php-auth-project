<?php
session_start();
include 'config.php';
if(!isset($_SESSION['user_id']))
{
    header("Location:login.php");
    exit();
}
$message=" ";

//Get user details
$id=isset($_GET['id']) ? $_GET['id'] :(isset($_POST['id']) ? $_POST['ID'] : 0);
$sql="SELECT * FROM users WHERE id=?";
$stmt=mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"i",$id);
mysqli_stmt_execute($stmt);
$result=mysqli_stmt_get_result($stmt);
$user=mysqli_fetch_assoc($result);

IF(!$user)
{
    die("User not found!");
}

//Update user
if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $phone   = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if(empty($name) || empty($email))
    {
        $message="❌ Name and Email are required!";
    }
    else
    {
        $sql="UPDATE users SET name=?,email=?,phone=?,address=? WHERE id=?";
        $stmt=mysqli_prepare($conn,$sql);
        mysqli_stmt_bind_param($stmt,"ssssi",$name,$email,$phone,$address,$id);
        if(mysqli_stmt_execute($stmt))
        {
    
            $message = "✅ User updated successfully!";
            // Refresh user data
            $sql  = "SELECT * FROM users WHERE id = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $user   = mysqli_fetch_assoc($result);
        } 
        else 
        {
            $message = "❌ Update failed!";
        }
    }
}

?>
<!DOCTYPE html>
<html>
<head><title>Edit User</title></head>
<body>
    <h2>Edit User</h2>
    <p><?= $message ?></p>
    <form method="POST" action="">
        <input type="hidden" name="id" value="<?= $user['id'] ?>">
        Name:    <input type="text"  name="name"    value="<?= htmlspecialchars($user['name']) ?>"  required><br><br>
        Email:   <input type="email" name="email"   value="<?= htmlspecialchars($user['email']) ?>" required><br><br>
        Phone:   <input type="text"  name="phone"   value="<?= htmlspecialchars($user['phone']) ?>" required><br><br>
        Address: <textarea name="address" required><?= htmlspecialchars($user['address']) ?></textarea><br><br>
        <input type="submit" value="Update User">
    </form>
    <br>
    <a href="manage_user.php">⬅️ Back to Manage Users</a>
</body>
</html>
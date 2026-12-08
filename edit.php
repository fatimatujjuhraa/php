<?php
session_start();
include 'config.php';
if (!isset($_SESSION['id'])) {
    header('location:login.php');
    exit;
}
$editId = (int) ($_GET['editId'] ?? '');
$query = "select * from students where id=$editId";
$result = mysqli_query($connection, $query);
$data = mysqli_fetch_assoc($result);
if (!$data) {
    header('location:all-users.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<body>
    <h2>Edit your information</h2>
    <form action="tasks.php" method="POST">
        <label>Name:</label><br>
        <input type="text" name="username" value="<?php echo $data['name']; ?>"><br><br>
        <label>Email:</label><br>
        <input type="email" name="email" value="<?php echo $data['email']; ?>"><br><br>
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="user-id" value="<?php echo $data['id']; ?>">
        <input type="submit" value="Update">
    </form>
</body>
</html>
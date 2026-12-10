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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit information</title>
    <link rel="stylesheet" href="assets/assets.css">
</head>
<body class="form-page">
    <main class="page">
        <section class="sheet">
            <h1>Edit your information</h1>
            <p class="lead">Update your name or email address, then save.</p>

            <form action="tasks.php" method="POST">
                <div class="field">
                    <label for="edit-name">Name</label>
                    <input id="edit-name" type="text" name="username" value="<?php echo $data['name']; ?>">
                </div>
                <div class="field">
                    <label for="edit-email">Email</label>
                    <input id="edit-email" type="email" name="email" value="<?php echo $data['email']; ?>">
                </div>
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="user-id" value="<?php echo $data['id']; ?>">
                <button class="btn" type="submit">Save changes</button>
            </form>

            <div class="links">
                <a href="all-users.php">Back to all users</a>
            </div>
        </section>
    </main>
</body>
</html>

<?php
    session_start();
    if (!isset($_SESSION['id'])) {
        header('location:login.php');
        exit;
    }
    include 'config.php';
    $logged_in_id = $_SESSION['id'];
    $query      = "select * from students where id !=$logged_in_id";
    $result     = mysqli_query($connection, $query);
    $total_rows = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <?php
        if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
            echo '<h1 style="color: red;">Admin</h1>';
        } else {
            echo '<h1 style="color: green;">User</h1>';
        }
    ?>
    <?php if (isset($_SESSION['fullname'])) { ?>
    <h2>Welcome <?php echo $_SESSION['fullname']; ?></h2>
    <a href="logout.php">Logout</a>
    <?php } ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?>
            <th>Actions</th>
            <?php } ?>
        </tr>
        <?php
            for ($i = 0; $i < $total_rows; $i++) {
                $data = mysqli_fetch_assoc($result);
          
        ?>
        <tr>
            <td><?php echo $data['id']; ?></td>
            <td><?php echo $data['name']; ?></td>
            <td><?php echo $data['email']; ?></td>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?>
            <td>
                <a href="edit.php?editId=<?php echo $data['id']; ?>">Edit</a>
                <a href="delete.php?newId=<?php echo $data['id']; ?>">Delete</a>
            </td>
            <?php } ?>
        </tr>
        <?php } ?>
    </table>
</body>
</html>

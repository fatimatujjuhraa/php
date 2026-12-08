<?php
     $sts = $_GET['info'] ?? '';
?>
<!DOCTYPE html>
<html>
<body>
    <h2>HTML Forms</h2>
    <h1><?php echo $sts;?></h1>
    <form action="tasks.php" method="POST">
        <label>Name:</label><br>
        <input type="text" name="username"><br><br>
        <label>Email:</label><br>
        <input type="email" name="email"><br><br>
        <label>Password:</label><br>
        <input type="password" name="pass"><br><br>
        <input type="hidden" name="action" value="reg">
        <input type="submit" value="Submit">
    </form>


</body>

</html>
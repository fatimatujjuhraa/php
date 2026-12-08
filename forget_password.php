<!DOCTYPE html>
<html>
<body>
    <h2>Forget password</h2>
    <form action="tasks.php" method="POST">
        <label>Email:</label><br>
        <input type="email" name="email"><br><br>
        <input type="hidden" name="action" value="forget_password">
        <input type="Submit" value="Reset password">
    </form>
</body>
</html>
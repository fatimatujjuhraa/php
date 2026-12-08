<!DOCTYPE html>
<html>
<body>
    <h2>Login</h2>
    <form action="tasks.php" method="POST">
        <label>Email:</label><br>
        <input type="email" name="email"><br><br>
        <label>Password:</label><br>
        <input type="password" name="pass"><br><br>
        <input type="hidden" name="action" value="lgn">
        <input type="submit" value="Submit">
          <a href="forget_password.php">Forget password</a>
    </form>
</body>
</html>
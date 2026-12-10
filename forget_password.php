<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot password</title> 
    <link rel="stylesheet" href="assets/assets.css"></head>
<body class="form-page"> 
    <main class="page"> 
        <section class="sheet">
            <h1>Forgot password</h1> 
            <p class="lead">Enter your email and a new password.</p>
<form action="tasks.php" method="POST">
                <div class="field">
                    <label for="reset-email">Email</label>
                    <input id="reset-email" type="email" name="email" autocomplete="email">
                </div>
                <div class="field">
                    <label for="reset-pass">New password</label>
                    <input id="reset-pass" type="password" name="pass" autocomplete="new-password">
                </div>
                <input type="hidden" name="action" value="forget_password">
                <button class="btn" type="submit">Reset password</button>
            </form>
            <div class="links">
                <a href="login.php">Back to sign in</a>
            </div>
        </section>
    </main>
</body>
</html>

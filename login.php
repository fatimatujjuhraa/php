<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in</title>
    <link rel="stylesheet" href="assets/assets.css">
</head>
<body class="form-page">
    <main class="page">
        <section class="sheet">
            <h1>Sign in</h1>
            <p class="lead">Enter your email and password to continue.</p>

            <form action="tasks.php" method="POST">
                <div class="field">
                    <label for="login-email">Email</label>
                    <input id="login-email" type="email" name="email" autocomplete="email">
                </div>
                <div class="field">
                    <label for="login-pass">Password</label>
                    <input id="login-pass" type="password" name="pass" autocomplete="current-password">
                </div>
                <input type="hidden" name="action" value="lgn">
                <button class="btn" type="submit">Sign in</button>
            </form>

            <div class="links">
                <a href="forget_password.php">Forgot your password?</a>
                <a href="register.php">New here? Create an account</a>
            </div>
        </section>
    </main>
</body>
</html>

<?php
     $sts = $_GET['info'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create account</title>
    <link rel="stylesheet" href="assets/assets.css">
</head>
<body class="form-page">
    <main class="page">
        <section class="sheet">
            <h1>Create account</h1>
            <p class="lead">Fill in your details to register.</p>
            <div class="notice"><?php echo $sts;?></div>
            <form action="tasks.php" method="POST">
                <div class="field">
                    <label for="reg-name">Name</label>
                    <input id="reg-name" type="text" name="username" autocomplete="name">
                </div>
                <div class="field">
                    <label for="reg-email">Email</label>
                    <input id="reg-email" type="email" name="email" autocomplete="email">
                </div>
                <div class="field">
                    <label for="reg-pass">Password</label>
                    <input id="reg-pass" type="password" name="pass" autocomplete="new-password">
                </div>
                <input type="hidden" name="action" value="reg">
                <button class="btn" type="submit">Create account</button>
            </form>
            <div class="links">
                <a href="login.php">Already registered? Sign in</a>
            </div>
        </section>
    </main>
</body>
</html>

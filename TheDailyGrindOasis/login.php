<!DOCTYPE html>
<html lang="en">
    <head>
        <?php include "includes/head.inc.php"; ?>
        <link rel="stylesheet" href="css/login.css">
        <script defer src="js/login.js"></script>
        <title>The Daily Grind Oasis - Login</title>
    </head>

    <body>
        <?php include "includes/nav.inc.php" ?>

        <header class="mt-4">
            <img src="images/logo.png" alt="The Daily Grind Oasis Logo">
        </header>

        <main class="container">
            <div class="row mx-3 justify-content-center">
                <form class="mt-3" id="loginForm" action="processLogin.php" method="POST">
                    <div class="form-group">
                        <label for="username">Username:</label>
                        <input class="form-control" type="text" id="username" name="username" placeholder="Enter your username"
                            maxlength="45" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password:</label>
                        <input class="form-control" type="password" id="password" name="password"
                            placeholder="Enter your password" required>
                    </div>
                    <div id="submitBtn">
                        <button class="btn btn-light rounded-pill px-5 py-2" type="submit">Submit</button>
                    </div>
                    <p>Don't have an account? <a href="register.php">Sign Up Here</a></p>
                </form>
            </div>
        </main>
        <?php include "includes/footer.inc.php"; ?>
    </body>
</html>
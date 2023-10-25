<!DOCTYPE html>
<html lang="en">

<head>
    <?php include "includes/head.inc.php"; ?>
    <link rel="stylesheet" href="css/register.css">
    <script defer src="js/register.js"></script>
    <title>Registration</title>
</head>

<body>
    <?php include "includes/nav.inc.php"; ?>

    <header class="mt-4">
        <img src="images/logo.png" alt="The Daily Grind Oasis Logo">
        <h2><b>Sign-up</b></h2>
        <p>Signup for your free account below!</p>
        <p>Already have an account? <a href="login.php">Go to Login page</a></p>
    </header>

    <main class="container">
        <div class="row mx-3 justify-content-center">
            <form class="mt-3 form-horizontal" id="registerForm" action="processRegister.php" enctype="multipart/form-data" method="post">
                <div class="form-group">
                    <label for="fname">First Name:</label>
                    <input class="form-control" type="text" id="fname" name="fname" placeholder="Enter Your First Name" maxlength="45">
                </div>
                <div class="form-group">
                    <label for="lname">Last Name*:</label>
                    <input class="form-control" type="text" id="lname" name="lname" placeholder="Enter Your Last Name" maxlength="45" required>
                </div>
                <div class="form-group">
                    <label for="email">Email*:</label>
                    <input class="form-control" type="email" id="email" name="email" placeholder="Enter Your Email" maxlength="45" required>
                </div>
                <div class="form-group">
                    <label for="pwd">Password*:</label>
                    <input class="form-control" type="password" id="pwd" name="pwd" placeholder="Enter Your Password" required>
                </div>
                <div class="form-group">
                    <label for="pwd_confirm">Confirm Password*:</label>
                    <input class="form-control" type="password" id="pwd_confirm" name="pwd_confirm" placeholder="Re-enter Your Password" required>
                    <span class="errorMsg">Passwords must match</span>
                </div>
                <div class="form-group">
                    <label for="contact">Contact Number*:</label>
                    <input class="form-control" type="tel" pattern="[0-9]{4}[0-9]{4}" id="contact" name="contact" placeholder="E.g. 91150245" required>
                </div>
                <p class="disclaimer">* Required Field</p>
                <div id="submitBtn">
                    <button class="btn btn-secondary rounded-lg" type="submit">Submit</button>
                </div>
            </form>
        </div>
    </main>
    <?php include "includes/footer.inc.php"; ?>
</body>

</html>
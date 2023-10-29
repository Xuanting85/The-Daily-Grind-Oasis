<!DOCTYPE html>
<html lang="en">

<head>
    <?php include "includes/head.inc.php"; ?>
    <link rel="stylesheet" href="css/confirmRegister.css">
    <title>Registration Confirmation</title>
</head>

<body>
    <?php include "includes/nav.inc.php" ?>

    <header class="mt-4">
        <img src="images/logo_coname.png" alt="The Daily Grind Oasis Logo">
        <h2><b>Thank You For Signing Up!</b></h2>
        <p>You can now login to your account with your email and password!</p>
        <div id="redirectBtn">
            <a class='btn btn-secondary rounded-lg' href='login.php' role='button'>Redirect to Login</a>
        </div>
    </header>

    <?php include "includes/footer.inc.php"; ?>
</body>

</html>
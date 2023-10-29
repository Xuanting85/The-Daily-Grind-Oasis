<?php
session_start();
session_unset();
session_destroy();
?>

<head>
    <?php include "includes/head.inc.php"; ?>
    <link rel="stylesheet" href="css/logout.css">
    <title>Logged Out</title>
</head>

<body>
    <?php include "includes/nav.inc.php" ?>

    <header class="mt-4">
        <img src="images/logo_coname.png" alt="The Daily Grind Oasis Logo">
        <h2><b>Successfully Logged Out!</b></h2>

        <div id="redirectBtn">
            <a class='btn btn-secondary rounded-lg' href='index.php' role='button'>Return to Home</a>
            <a class='btn btn-info rounded-lg' href='login.php' role='button'>Log In with Another Account</a>
        </div>
    </header>

    <?php include "includes/footer.inc.php"; ?>
</body>
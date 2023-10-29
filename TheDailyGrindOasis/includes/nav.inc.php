<nav class="navbar sticky-top navbar-expand-sm navbar-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <img class="logo" src="images/logo.png" alt="The Daily Grind Oasis Logo">
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="collapseBtn" role="button"><i class="fa fa-bars" aria-hidden="true"></i></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item active">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="products.php">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php">About Us</a>
                </li>
            </ul>
            <ul class="d-flex navbar-nav">
                <?php
                session_start();

                if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"]) {
                    if ($_SESSION['user_type'] === 'admin') {
                        // user is admin, show admin page
                        echo "<li class=\"nav-item\"><a class=\"nav-link\" href=\"admin.php\"><i class=\"fa fa-cog\"></i>Add Products</a></li>";
                    } else {
                        // user is member
                        echo "<li class=\"nav-item\"><a class=\"nav-link\" href=\"cart.php\"><i class=\"fa-solid fa-cart-shopping icons\"></i>Cart</a></li>";
                        echo "<li class=\"nav-item\"><a class=\"nav-link\" href=\"profile.php\"><i class=\"fa-regular fa-user\"></i>" . $_SESSION['user'] . "</a></li>";
                    }
                    echo "<li class=\"nav-item\"><a class=\"nav-link\" href=\"logout.php\"><i class=\"fa-solid fa-right-to-bracket\"></i>Logout</a></li>";
                } else {
                    // user is not logged in, show login page
                    echo "<li class=\"nav-item\"><a class=\"nav-link\" href=\"login.php\"><i class=\"fa-regular fa-user\"></i>Login / Signup</a></li>";
                }
                ?>

            </ul>
        </div>
    </div>
</nav>
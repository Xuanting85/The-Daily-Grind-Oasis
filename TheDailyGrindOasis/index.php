<!DOCTYPE html>
<html lang="en">

<head>
    <?php include "includes/head.inc.php"; ?>
    <link rel="stylesheet" href="css/main.css">
    <script src="main.js"></script>
    <title>The Daily Grind Oasis - Home</title>
</head>

<body>
    <?php include "includes/nav.inc.php" ?>
    <main>
        <section id="hero">
        <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="images/coffee1.png" alt="First slide">
                    <div class="carousel-container">
                        <div class="carousel-content">
                            <h2 class="animate__animated animate__fadeInDown"><span> The Daily Grind </span> Oasis</h2>
                            <div>
                                <a href="products.php" class="btn-menu animate__animated animate__fadeInUp scrollto">Our products</a>
                    </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="images/coffee2.png" alt="Second slide">
                </div>
                <div class="carousel-item">
                    <img src="images/coffee3.png" alt="Third slide">
                    <div class="carousel-container">
                        <div class="carousel-content container-sm">
                        <h2 class="animate__animated animate__fadeInDown">Credits</h2>
                        <p class="animate__animated animate__fadeInUp">ASHLINDER KAUR DO S. AJAIB SINGH <br> 2202636</p>
                        <p class="animate__animated animate__fadeInUp">LEO EN QI VALERIE <br> 2202795 </p>
                        <p class="animate__animated animate__fadeInUp">SHU HAIJIE <br> 2202050</p>
                        <p class="animate__animated animate__fadeInUp">SERI HANZALAH BTE HANIFFAH <br> 2201601</p>
                        <p class="animate__animated animate__fadeInUp">TEO XUANTING <br> 2202217</p>
                        <p class="animate__animated animate__fadeInUp">TIAN YUE XIAO BRYON <br> 2201615</p>
                        </div>
                </div>
                </div>
            </div>
            <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>
    </main>
    <main id="main">
        <?php include "includes/footer.inc.php"; ?>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.2.3/js/bootstrap.min.js"></script>
    </main>
</body>

</html>
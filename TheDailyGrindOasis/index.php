<head>
    <?php include "includes/head.inc.php"; ?>
    <link rel="stylesheet" href="css/index.css">
    <title>Home</title>
</head>

<body>
    <?php include "includes/nav.inc.php" ?>

    <div class="carousel slide" data-ride="carousel" id="carouselExampleIndicators">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img alt="First slide" class="d-block w-100" src="images/coffee1.jpg">
                <div class="carousel-caption d-none d-md-block">
                    <h2><span> The Daily Grind </span> Oasis</h2>
                    <p><a href="products.php">Our products</a></p>
                </div>
            </div>
            <div class="carousel-item second-slide">
                <img alt="Second slide" class="d-block w-100" src="images/coffee2.jpg">
                <div class="carousel-caption d-none d-md-block">
                    <h2>Credits</h2>
                    <p>ASHLINDER KAUR DO S. AJAIB SINGH <br> 2202636</p>
                    <p>LEO EN QI VALERIE <br> 2202795</p>
                    <p>SHU HAIJIE <br> 2202050</p>
                    <p>SERI HANZALAH BTE HANIFFAH <br> 2201601</p>
                    <p>TEO XUANTING <br> 2202217</p>
                    <p>TIAN YUE XIAO BRYON <br> 2201615</p>
                </div>
            </div>
        </div>
        <a class="carousel-control-prev" data-slide="prev" href="#carouselExampleIndicators" role="button">
            <span aria-hidden="true" class="carousel-control-prev-icon"></span> 
            <span class="sr-only">Previous</span>
        </a> 
        <a class="carousel-control-next" data-slide="next" href="#carouselExampleIndicators" role="button">
            <span aria-hidden="true" class="carousel-control-next-icon"></span> 
            <span class="sr-only">Next</span>
        </a>
    </div>

    <?php include "includes/footer.inc.php"; ?>
</body>

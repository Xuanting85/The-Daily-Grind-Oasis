<head>
    <?php include "includes/head.inc.php"; ?>
    <link rel="stylesheet" href="css/about.css">
    <title>About Us</title>
</head>

<body>
    <?php include "includes/nav.inc.php"; ?>

    <header class="mt-4">
        <h2>About Us</h2>
    </header>

    <main class="container">
        <section class="mt-3 mx-3" id="description">
            <p class="text-justify">
                <b>Welcome to The Daily Grind Oasis: Your Destination for Coffee Bliss!</b>
                <br><br>
                Indulge your passion for all things coffee with The Daily Grind Oasis, your online haven for all coffee enthusiasts.
                Whether you're a dedicated coffee connoisseur or just seeking to satisfy your daily caffeine craving, we have you covered.
                Our website is a coffee lover's paradise, designed to cater to all your coffee needs, from beans to powders and everything in between.

                <br><br><b>Explore Our Premium Coffee Selection:</b><br>
                At The Daily Grind Oasis, we take coffee seriously, and our selection reflects our commitment to quality.
                Choose from a vast array of premium coffee beans sourced from around the world. From the rich, full-bodied flavors of Colombian beans
                to the exotic, aromatic notes of Ethiopian varieties, our coffee collection is a journey through the world of coffee, all from the comfort of your home.

                <br><br><b>Exceptional Coffee Powder Options:</b><br>
                For those who prefer the convenience of coffee powder, we offer an extensive range of finely ground coffee that retains the essence of the beans.
                Our grinding process ensures that each cup you brew boasts exceptional freshness and flavor.
                Whether you savor a strong espresso or prefer the mellow tones of a French press, our selection of coffee powders has something to delight every palate.
            </p>
        </section>

        <div class="row text-center mt-5">
            <section class="col-sm">
                <h4>Locate us</h4>
                <br>
                <address>172 Ang Mo Kio Ave 8, Singapore 567739</address>
                <div class="embed-responsive embed-responsive-16by9 img-fluid" style="height:380px;">
                    <iframe width="600" height="450" style="border:0" loading="lazy" allowfullscreen 
                    src="https://www.google.com/maps/embed/v1/place?q=place_id:ChIJq6GwbekW2jERzeHWu0_lCz0&key=AIzaSyBh5WG0BrpB1ZSr2nYIE57QgwA7e7gcaRo"></iframe>
                </div>
            </section>
            <section class="col-sm">
                <?php include "enquiry.php" ?>
            </section>
        </div>
    </main>

    <?php include "includes/footer.inc.php"; ?>
</body>
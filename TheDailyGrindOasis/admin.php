<head>
    <?php include "includes/head.inc.php"; ?>
    <link rel="stylesheet" href="css/admin.css">
    <title>Admin</title>
</head>

<body>
    <?php include "includes/nav.inc.php"; ?>

    <main class="container">
        <div class="col-sm-12 text-center mt-5">
            <section id="product-table">
                <header>
                    <h2>Products Table</h2>
                </header>
                <div class="wrapper">
                    <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#modalcreateForm">+ Add Product</button>
                    <form class="form-inline my-2 my-lg-0">
                        <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search">
                        <button class="btn btn-outline-primary my-2 my-sm-0" type="submit">Search</button>
                    </form>
                </div>
                <div class="modal fade" id="modalcreateForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header text-center">
                                <h4 class="modal-title w-100 font-weight-bold">Add Product</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>

                            <form action="processProduct.php" method="post" enctype="multipart/form-data">
                                <div class="modal-body mx-3">

                                    <!-- Product Name -->
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="pname">Name:</label>
                                            <input class="form-control" type="text" id="pname" name="pname" placeholder="Enter Product Name" required>
                                        </div>
                                    </div>

                                    <!-- Product Image -->
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="pimage">Image:</label>
                                            <input class="form-control-file" type="file" accept="image/png, image/jpeg" id="pimage" name="pimage" required>
                                        </div>
                                    </div>

                                    <!-- Product Description -->
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="pdescription">Description:</label>
                                            <textarea class="form-control" type="text" id="pdescription" name="pdescription" placeholder="Enter Product Description" required></textarea>
                                        </div>
                                    </div>

                                    <!-- Product Price -->
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="price">Price:</label>
                                            <input class="form-control" type="text" pattern="^\$?\d+(\.\d{1,2})?$" id="price" name="price" placeholder="e.g., $19.00" required>
                                        </div>
                                    </div>

                                    <!-- Bean Species of Product -->
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="bean_species">Bean Species:</label>
                                            <select class="form-control" id="bean_species" name="bean_species" required>
                                                <option value="arabica">Arabica</option>
                                                <option value="robusta">Robusta</option>
                                                <option value="arabica-roubusta">Arabica and Robusta</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Country -->

                                    <!-- Acidity -->
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="acidity">Coffee Acidity:</label>
                                            <div class="acidity_rating">
                                                <input type="radio" id="1" name="rating" value="1"><label for="1">☆</label>
                                                <input type="radio" id="2" name="rating" value="2"><label for="2">☆</label>
                                                <input type="radio" id="3" name="rating" value="3"><label for="3">☆</label>
                                                <input type="radio" id="4" name="rating" value="4"><label for="4">☆</label>
                                                <input type="radio" id="5" name="rating" value="5"><label for="5">☆</label>
                                            </div>
                                            <span class="acidity-label">1: Not acidic, 5: Very acidic</span>
                                        </div>
                                    </div>

                                    <!-- Coffee Roast -->
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="roast">Coffee Roast:</label>
                                            <select class="form-control" id="roast" name="roast" required>
                                                <option value="light">Light</option>
                                                <option value="medium">Medium</option>
                                                <option value="medium-dark">Medium-Dark</option>
                                                <option value="dark">Dark</option>
                                                <option value="very-dark">Very Dark</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Strength -->
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="strength">Coffee Strength:</label>
                                            <div class="strength_rating">
                                                <input type="radio" id="1" name="rating" value="1"><label for="1">☆</label>
                                                <input type="radio" id="2" name="rating" value="2"><label for="2">☆</label>
                                                <input type="radio" id="3" name="rating" value="3"><label for="3">☆</label>
                                                <input type="radio" id="4" name="rating" value="4"><label for="4">☆</label>
                                                <input type="radio" id="5" name="rating" value="5"><label for="5">☆</label>
                                            </div>
                                            <span class="strength-label">1: Less caffeine, 5: More caffeine</span>
                                        </div>
                                    </div>

                                    <!-- Category Name of Product -->
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="category">Coffee Category</label>
                                            <select class="form-control" id="category" name="category" required>
                                                <option value="bean">Bean</option>
                                                <option value="powder">Powder</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div id="submitBtn" class="row d-flex justify-content-center align-content-center">
                                    <button class="btn btn-secondary rounded-lg" type="submit">Save</button>
                                </div>
                        </div>
                        </form>
                    </div>
                </div>
        </div>
        <div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Image</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Bean Species</th>
                        <th>Origin</th>
                        <th>Acidity</th>
                        <th>Roast</th>
                        <th>Strength</th>
                        <th>Category</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>
        </section>
        </div>
    </main>

    <?php include "includes/footer.inc.php"; ?>
</body>
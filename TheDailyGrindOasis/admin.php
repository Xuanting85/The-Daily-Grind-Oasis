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

                            <form action="process_product.php" method="post" enctype="multipart/form-data">
                                <div class="modal-body mx-3">
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="pname">Name:</label>
                                            <input class="form-control" type="text" id="pname" name="pname" placeholder="Enter Product Name" required>
                                        </div>
                                    </div>
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="pimage">Image:</label>
                                            <input class="form-control-file" type="file" accept="image/png, image/jpeg" id="pimage" name="pimage" required>
                                        </div>
                                    </div>
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="pdescription">Description:</label>
                                            <textarea class="form-control" type="text" id="pdescription" name="pdescription" placeholder="Enter Product Description" required></textarea>
                                        </div>
                                    </div>
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="price">Price:</label>
                                            <input class="form-control" type="text" pattern="^\$?\d+(\.\d{1,2})?$" id="price" name="price" placeholder="e.g., $19.00" required>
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
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <?php include "includes/footer.inc.php"; ?>
</body>
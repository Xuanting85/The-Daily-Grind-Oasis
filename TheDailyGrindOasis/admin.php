<head>
    <?php include "includes/head.inc.php"; ?>
    <link rel="stylesheet" href="css/admin.css">
    <title>Admin</title>
</head>

<body>
    <?php include "includes/nav.inc.php" ?>

    <main class="container-fluid">
        <div class="col-sm-12 text-center mt-5">
            <section id="product-table">
                <header>
                    <h2>Products Table</h2>
                </header>
                <div class="wrapper">
                    <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#modalCreateForm">+ Add Product</button>
                    <form class="form-inline my-2 my-lg-0">
                        <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search">
                        <button class="btn btn-outline-primary my-2 my-sm-0" type="submit">Search</button>
                    </form>
                </div>

                <!-- ########################################################################## Modals to CRUD products ########################################################################## -->
                <!-- Modal to add product -->
                <div class="modal fade" id="modalCreateForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header text-center">
                                <h4 class="modal-title w-100 font-weight-bold">Add Product</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>

                            <form action="create_product.php" method="post" enctype="multipart/form-data">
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

        <?php
        session_start();
        if (isset($_SESSION['success_msg'])) {
            echo "<script>alert('" . $_SESSION['success_msg'] . "')</script>";
            unset($_SESSION['success_msg']);
        }

        //DISPLAY ROW DATA AFTER PRODUCT CREATION
        // Initialize variables
        $errorMsg = "";
        $success = true;
        $page = isset($_GET['page']) ? $_GET['page'] : 1;
        $rowsPerPage = 3;

        // Create database connection
        $config = parse_ini_file('../../private/db-config.ini');
        $conn = new mysqli($config['servername'], $config['username'], $config['password'], $config['dbname']);

        // Check connection
        if ($conn->connect_error) {
            $errorMsg = "Connection failed: " . $conn->connect_error;
            $success = false;
        } else {
            // Calculate limit and offset
            $limit = $rowsPerPage;
            $offset = ($page - 1) * $rowsPerPage;

            // Prepare the statement
            $stmt = $conn->prepare("SELECT COUNT(*) FROM tdgo.products");
            $stmt->execute();
            $stmt->bind_result($totalRows);
            $stmt->fetch();
            $stmt->close();

            $totalPages = ceil($totalRows / $rowsPerPage);

            $stmt = $conn->prepare(
                "SELECT p.product_id, p.pname, p.pimage, p.pdescription, p.pprice, p.bean_species, p.country_origin, p.acidity, p.roast, p.strength, c.cname
                        FROM tdgo.products p
                        JOIN tdgo.category c ON p.category_id = c.category_id
                        ORDER BY p.product_id
                        LIMIT ?, ?"
            );
            $stmt->bind_param('ii', $offset, $limit);

            // Execute the query
            if (!$stmt->execute()) {
                $errorMsg = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
                $success = false;
            } else {
                // Bind the result variables
                $stmt->bind_result($pid, $pname, $pimage, $pdescription, $pprice, $bspecies, $country, $acidity, $roast, $strength, $cname);

                // Display the rows
                echo '<div>';
                echo '<table class="table table-hover" id="pdTable">';
                echo '<thead>';
                echo '<tr>';
                echo '<th>Id</th>';
                echo '<th>Name</th>';
                echo '<th>Image</th>';
                echo '<th>Description</th>';
                echo '<th>Price</th>';
                echo '<th>Bean Species</th>';
                echo '<th>Country</th>';
                echo '<th>Acidity</th>';
                echo '<th>Roast</th>';
                echo '<th>Strength</th>';
                echo '<th>Category</th>';
                echo '<th>Actions</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';

                while ($stmt->fetch()) {
                    echo '<tr>';
                    echo '<td>' . $pid . '</td>';
                    echo '<td>' . $pname . '</td>';
                    echo "<td><img src='" . $pimage . "' alt='" . $pname . "' height='60' width='60'></td>";
                    echo '<td>' . $pdescription . '</td>';
                    echo '<td>' . $pprice . '</td>';
                    echo '<td>' . $bspecies . '</td>';
                    echo '<td>' . $country . '</td>';
                    echo '<td>' . $acidity . '</td>';
                    echo '<td>' . $roast . '</td>';
                    echo '<td>' . $strength . '</td>';
                    echo '<td>' . $cname . '</td>';
                    echo "<td><button class='btn btn-primary btn-sm editBtn' data-id='{$row['id']}' data-toggle='modal' data-target='#modalEditForm'>Edit</button>"
                        . "<button class='btn btn-danger btn-sm delBtn' data-id='{$row['id']}' data-toggle='modal' data-target='#modalDeleteForm'>Delete</button></td>";
                    echo '</tr>';
                }
                echo '</tbody>';
                echo '</table>';
            }
            $stmt->close();
        }
        if (!$success) {
            echo "<h1>Error retrieving products</h1>";
            echo "<p>" . $errorMsg . "</p>";
        }
        $conn->close();

        if ($totalPages > 1) {
            echo '<nav aria-label="Page navigation">';
            echo '<ul class="pagination">';

            if ($page > 1) {
                echo '<li class="page-item"><a class="page-link" href="?page=1">&laquo;</a></li>';
                $prevPage = $page - 1;
                echo '<li class="page-item"><a class="page-link" href="?page=' . $prevPage . '">&lt;</a></li>';
            }

            $startPage = max(1, $page - 5);
            $endPage = min($totalPages, $page + 5);

            for ($i = $startPage; $i <= $endPage; $i++) {
                if ($i == $page) {
                    echo '<li class="page-item active"><a class="page-link" href="#">' . $i . '</a></li>';
                } else {
                    echo '<li class="page-item"><a class="page-link" href="?page=' . $i . '">' . $i . '</a></li>';
                }
            }

            if ($page < $totalPages) {
                $nextPage = $page + 1;
                echo '<li class="page-item"><a class="page-link" href="?page=' . $nextPage . '">&gt;</a></li>';
                echo '<li class="page-item"><a class="page-link" href="?page=' . $totalPages . '">&raquo;</a></li>';
            }

            echo '</ul>';
            echo '</nav>';
        }
        ?>
        </div>
        </section>
        </div>
    </main>

    <?php include "includes/footer.inc.php"; ?>
</body>
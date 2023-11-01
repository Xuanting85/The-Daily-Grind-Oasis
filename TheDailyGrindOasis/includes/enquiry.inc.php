<php>
    <h4>Send Us An Enquiry</h4>
    <br>
    <br>
    <form action="sendEnquiry.php" method="POST">
        <div class="form-group text-left">
            <?php
            if (isset($_SESSION["loggedin"])) {
                if ($_SESSION["loggedin"]) {
                    echo "<input type=\"text\" name=\"fullName\" readonly class=\"form-control-plaintext\" id=\"staticLname\" value=\"" . $_SESSION['user'] . "\" required>";
                } else {
                    echo "<label for=\"fullName\">Full Name</label>";
                    echo "<input type=\"text\" name=\"fullName\" class=\"form-control\" id=\"fullName\" required>";
                }
            } else {
                echo "<label for=\"fullName\">Full Name</label>";
                echo "<input type=\"text\" name=\"fullName\" class=\"form-control\" id=\"fullName\" required>";
            }
            ?>
        </div>
        <div class="form-group text-left">
            <?php
            if (isset($_SESSION["loggedin"])) {
                if ($_SESSION["loggedin"]) {
                    echo "<input type=\"text\" name=\"email\" readonly class=\"form-control-plaintext\" id=\"staticEmail\" value=\"" . $_SESSION['email'] . "\" required>";
                } else {
                    echo "<label for=\"email\">Email</label>";
                    echo "<input type=\"email\" name=\"email\" class=\"form-control\" id=\"email\" required>";
                }
            } else {
                echo "<label for=\"email\">Email</label>";
                echo "<input type=\"email\" name=\"email\" class=\"form-control\" id=\"email\" required>";
            }
            ?>
            <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
        </div>
        <div class="form-group text-left">
            <label for="category">Category</label>
            <select class="form-control" id="category" name="category">
                <option>Purchase Issues</option>
                <option>Enquiries</option>
                <option>Others</option>
            </select>
        </div>
        <div class="form-group text-left">
            <label for="question">Enquiry</label>
            <textarea class="form-control" id="question" rows="3" name="content" required></textarea>
        </div>
        <button type="submit" class="btn btn-secondary">Submit</button>
    </form>
</php>
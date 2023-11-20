<head>
    <?php include "includes/head.inc.php"; ?>
    <link rel="stylesheet" href="css/enquiry.css">
    <script type="module" defer src="https://www.gstatic.com/firebasejs/10.6.0/firebase-app.js"></script>
    <script type="module" defer src="https://www.gstatic.com/firebasejs/10.6.0/firebase-firestore.js"></script>
    <script type="module" defer src="js/firebase-config.js"></script>
    <script type="module" defer src="js/enquiry.js"></script>
</head>

<body>
    <?php
    session_start();
    $loggedIn = isset($_SESSION['email']);
    $emailValue = $loggedIn ? $_SESSION['email'] : '';
    $emailRequired = $loggedIn ? 'readonly' : 'required';
    ?>

    <h4>Send Us an Enquiry</h4>
    <br><br>
    <form id="enquiryForm">
        <div class="form-group text-left">
            <label for="fullName">Full Name</label>
            <input type="text" name="fullName" class="form-control" id="fullName" required>
        </div>
        <div class="form-group text-left">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?php echo $emailValue; ?>" <?php echo $emailRequired; ?> required>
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
        <button type="submit" class="btn btn-secondary" id="submitEnquiryButton">Submit</button>
    </form>
</body>

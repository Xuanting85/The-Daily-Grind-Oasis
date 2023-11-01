<?php
// Check if the user is logged in
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"]) {
    $fullName = $_SESSION['user'];
    $email = $_SESSION['email'];
    $readOnly = 'readonly';
} else {
    $fullName = '';
    $email = '';
    $readOnly = '';
}
?>

<h4>Send Us An Enquiry</h4>
<br>
<br>
<form action="sendEnquiry.inc.php" method="POST">
    <div class="form-group text-left">
        <?php if ($readOnly === 'readonly'): ?>
            <input type="text" name="fullName" readonly class="form-control-plaintext" id="staticLname" value="<?= $fullName ?>" required>
        <?php else: ?>
            <label for="fullName">Full Name</label>
            <input type="text" name="fullName" class="form-control" id="fullName" value="<?= $fullName ?>" required>
        <?php endif; ?>
    </div>
    <div class="form-group text-left">
        <?php if ($readOnly === 'readonly'): ?>
            <input type="text" name="email" readonly class="form-control-plaintext" id="staticEmail" value="<?= $email ?>" required>
        <?php else: ?>
            <label for="email">Email</label>
            <input type="email" name="email" class="form-control" id="email" value="<?= $email ?>" required>
        <?php endif; ?>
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

<?php
session_start();
$title = "Contacts";
require "./sections/header.php";
?>
<?php if (!empty($_SESSION["success_mail"])): ?>
    <div class="alert alert-success">
        <?= $_SESSION["success_mail"]; ?>
        <?php unset($_SESSION["success_mail"]);
        ?>
    </div>
<?php endif; ?>

<h1>Contacts</h1>

<form action="check_contact.php" method="post">
    <div class="text-danger"><?= $_SESSION["error_username"] ?? '' ?></div>
    <input type="text" name="username" value="<?= $_SESSION['user_name'] ?? '' ?>" placeholder="write the name" class="form-control mb-3">

    <div class="text-danger"><?= $_SESSION["error_email"] ?? '' ?></div>
    <input type="email" name="email" value="<?= $_SESSION['email'] ?? '' ?>" placeholder="write the email" class="form-control mb-3">

    <div class="text-danger"><?= $_SESSION["error_subject"] ?? '' ?></div>
    <input type="text" name="subject" value="<?= $_SESSION['subject'] ?? '' ?>" placeholder="subject" class="form-control mb-3">

    <div class="text-danger"><?= $_SESSION["error_message"] ?? '' ?></div>
    <textarea name="message" placeholder="your message" class="form-control mb-3"><?= $_SESSION['message'] ?? '' ?></textarea>

    <button type="submit" class="btn btn-success">Send</button>
</form>

<?php
require "./sections/footer.php";
?>
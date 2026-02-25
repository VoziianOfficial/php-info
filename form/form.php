<?php
//action = "" - атрибут для выбора страницы где будет происходить обработка данных 
// method="get/post" -  метод передачи данных из формы
$title = "Form";
require "../sections/header.php";
?>


<div class="container mt-4">
    <h1>Form</h1>
    <form action="check_post.php" method="post">
        <input type="text" name="user-name" placeholder="write your name" class="form-control mb-3">
        <input type="email" name="user-email" placeholder="write your email" class="form-control mb-3">
        <input type="password" name="user-password" placeholder="write your password" class="form-control mb-3">
        <textarea name="message" class="form-control mb-3" placeholder="write your message"></textarea>
        <button type="submit" class="btn btn-success  mb-4">Send</button>
</div>
</form>

<?php
require "../sections/footer.php";
?>
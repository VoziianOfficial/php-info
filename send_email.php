<?php
require "./sections/header.php";
?>
<h1>Send email</h1>

<?php
$message = "Сообщение";
$to = "vova@gmail.com";
$from = "sasha@gmail.com";
$subject = "Тема сообщения";

$subject = "=?utf-8?B?" . base64_encode($subject) . "?="; //кодировка темы письма для того что бы письма можно было отправлять на кирилице тоже
$header = "From: $from\r\nReply-to: $from\r\nContent-type:text/plain; charset=utf-8\r\n";

mail($to, $subject, $message, $header);
?>






<?php
require "./sections/footer.php";
?>
<?php
session_start();

//htmlspecialchars() она в качестве параметра получает строку и из эой строки удаляет все html теги если они есть;

// trim($_POST["username"]) убирает лишнии пробелы

//$_POST — это специальный массив в PHP, который хранит данные, отправленные из формы методом POST.



// 1. Собираем данные
$user_name = htmlspecialchars(trim($_POST["username"]));
$email     = htmlspecialchars(trim($_POST["email"]));
$subject   = htmlspecialchars(trim($_POST["subject"]));
$message   = htmlspecialchars(trim($_POST["message"]));

// 2. Сохраняем в сессию, чтобы данные не стерлись из полей ввода
$_SESSION["user_name"] = $user_name;
$_SESSION["email"]     = $email;
$_SESSION["subject"]   = $subject;
$_SESSION["message"]   = $message;

// 3. Сбрасываем старые ошибки и сообщения об успехе
$_SESSION["error_username"] = "";
$_SESSION["error_email"]    = "";
$_SESSION["error_subject"]  = "";
$_SESSION["error_message"]  = "";
$_SESSION["success_mail"]   = "";

// 4. Проверки (теперь каждая по отдельности)
if (strlen($user_name) < 1) {
    $_SESSION["error_username"] = "Write your correct name";
}
if (strlen($email) < 5 || strpos($email, "@") === false) {
    $_SESSION["error_email"] = "This email is not correct";
}
if (strlen($subject) <= 5) {
    $_SESSION["error_subject"] = "This theme is too short";
}
if (strlen($message) <= 5) {
    $_SESSION["error_message"] = "This message is too short";
}

// 5. ЛОГИКА ОТПРАВКИ
// Проверяем: если ВСЕ ошибки остались пустыми — значит, всё введено верно
if (
    $_SESSION["error_username"] == "" &&
    $_SESSION["error_email"]    == "" &&
    $_SESSION["error_subject"]  == "" &&
    $_SESSION["error_message"]  == ""
) {
    // Формируем заголовки письма
    $subject_mail = "=?utf-8?B?" . base64_encode($subject) . "?=";
    $headers = "From: $email\r\nReply-to: $email\r\nContent-type:text/plain; charset=utf-8\r\n";

    // Отправляем
    mail("admin@gmail.com", $subject_mail, $message, $headers);

    // Только при УСПЕХЕ очищаем введенные данные, чтобы форма обнулилась
    unset($_SESSION["user_name"], $_SESSION["email"], $_SESSION["subject"], $_SESSION["message"]);

    // Пишем сообщение об успехе
    $_SESSION["success_mail"] = "You successfully sent the message!";
}

// УДАЛИЛИ session_unset(); отсюда!

// 6. Редирект обратно на страницу контактов
header("Location: contacts.php");
exit;

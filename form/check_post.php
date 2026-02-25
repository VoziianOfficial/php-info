<?php
// print_r($_POST); //функция которая выводит весь массив данных на экран. 
// print_r($_GET); // разница между обращениями к глобальному массиву post и get в том что при работе с post данные передаются скрытно а с get все данные передаются через url адресс
/*
 При использовании $_GET пользователь сможет сохранить ссылку, отправить ее кому-то, обновить страницу и поиск не пропадет.(Есть ограничения по длине)
 А $_POST хорошо подходит для форм и паролей. (Можно передавать много данных)
*/



// Получаем данные из формы
$name = trim($_POST["user-name"] ?? ''); //убираем лишние пробелы сразу при создании переменных
$email = trim($_POST["user-email"] ?? ''); // знаки вопроса помогают избежать ошибок Undefined index
$password = $_POST["user-password"] ?? '';
$message = trim($_POST["message"] ?? '');

// Валидация формы
if ($name === '') {
    echo "Write user name please";
} elseif (strlen($name) <= 1) { //проверяем длину имени 
    echo "This name is not correct";
} elseif ($email === '' || $password === '' || $message === '') { //проверяем заполнены ли все поля
    echo "Write all form fields";
} else {
    // Хэшируем пароль и сохраняем в отдельной переменной hashedPassword
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Выводим данные безопасно (не показываем пароль)
    echo "<h1>All data:</h1>";
    echo "<p>Name: $name</p>";
    echo "<p>Email: $email</p>";
    echo "<p>Password (hashed): $hashedPassword</p>";
    echo "<p>Message: $message</p>";

    header('Location: /index.php'); //позволяет переадресовать пользователя на другую страницу после отправки формы 
    exit; // код дальше выполняться не будет
}

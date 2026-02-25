<?php
$title = "About";
// Подключаем header
require "./sections/header.php";
?>

<h1>FILES PAGE</h1>

<?php
// $file = fopen("text.txt", "w");
/*
'w' открыть для письма
'r' открать для чтения 
'a' открыть для добавления
*/
// fwrite($file, "Example text\nI'm new coder"); // вписываем в документ 

// fclose($file); // закрываем файл

// $filename = "text.txt";

// $file = fopen($filename, "r");
// $content = fread($file, filesize($filename));
// echo $content;
// fclose($file);


// file_put_contents("a.txt", "TEXT"); // вписать в определенный файл
// echo file_get_contents("a.txt") . "<br>"; // получить содержимое определенного файлв
// echo file_exists("a.txt") . "<br>"; //проверяет наличие файла 
// rename("a.txt", "new_name.txt"); //позволяет переименовать файл
// echo fileperms(__FILE__); // показывает права доступа файла
// chmod("new_name.txt", 0644); //меняет права доступа
// unlink("new_name.txt"); //удалить файл 

// Подключаем footer
require "./sections/footer.php";
?>
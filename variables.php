<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Variables</title>
</head>
<?php
$title = "Variables";
// Подключаем header
require "./sections/header.php";
?>

<h1>Variables and data types Page </h1>

<body>
    <?php
    //Coздание Константы
    // define("MY_AGE", 29);
    // echo MY_AGE . '<br>';


    // Variables
    // $number = 13; // присваиваем 13
    // $num = 7; // присваиваем 7

    // echo "<p>number = $number</p>"; //выводим переменную number

    // $number = 10; // переназначаем переменную number на 10
    // echo "<p>number после переназначения = $number</p>";

    // // Вывод суммы number и num
    // echo "<p>number + num = " . ($number + $num) . "</p>";

    // // Вывод отдельно каждой
    // echo "<p>number = $number, num = $num</p>";

    // //Конкатенация переменных
    // $srt = "Переменная";
    // echo "<p>$srt: $number</p>";

    //Data types
    // $number = 7; //int
    // $bool = true; //boolean
    // $string = "Auto"; //string
    // $num = -0.6; //float

    //Соеденение двух типов 
    // $a = 0.5;
    // $b = '0.5';

    // echo "<p>" . ($a + $b) . "</p>"; // Сложение получилось 
    // echo  "<p>" . ($a + floatval($b)) . "</p>"; // Но для правильного сложение нужно перевести строку в float

    //========== Math operations ==========
    // $x = 10;
    // $y = 5;

    // echo $x + $y . '<br>';
    // echo $x - $y . '<br>';
    // echo $x * $y . '<br>';
    // echo $x / $y . '<br>';
    // echo $x % $y . '<br>';

    // $x = $x + 10;  // произфодим какое либо Math действие над существующей переменной 
    // echo $x . '<br>';
    // $y += 10; // сокращенная версия
    // echo $y . '<br>';

    //Добавление единицы к переменной 
    // $x += 1; //обычная версия
    // $x++; //сокращенная
    // $x--;

    //============ String ==========
    // $string = 'Hello';
    // echo "VAR: " . $string . '<br>'; // обычная версия
    // echo "VAR $string <br>"; // сокращенная версия, но работает только если ковички ""
    // echo "<input type='text'> <br>"; // вывод html

    ?>


</body>
<?php
// Подключаем footer
require "./sections/footer.php";
?>

</html>
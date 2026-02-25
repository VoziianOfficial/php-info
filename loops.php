<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOOPS</title>
</head>
<?php
$title = "Loops";
// Подключаем header
require "./sections/header.php";
?>
<h1>Loops Page</h1>

<body>
    <?php

    //================================= LOOPS ========================================

    /*
Циклы это специальные конструкции 
благодаря которым мы можем выполнять код несколько раз подряд, с
амостоятельно выбирая количество раз.
*/

    //============ for() ===========

    // for ($i = 100; $i >= 20; $i -= 5) {
    //     echo $i . "<br>";
    // };

    //============ While() ===========

    // $i = 1;

    // while ($i <= 10) {
    //     echo $i . "<br>";
    //     $i++;
    // }

    //============ do While() ===========

    // $i = 100;
    // do {
    //     echo $i . "<br>";
    // } while ($i < 10);

    //============ ОПЕРАТОРЫ В ЦИКЛАХ ==========

    //break позволяет полностью выйти из цикла 

    // for ($el = 100; $el > 10; $el /= 2) {
    //     if ($el < 15)
    //         break;
    //     echo $el . "<br>";
    // }

    // continua пропускает одну итерацию внутри цикла

    // for ($el = 100; $el > 10; $el /= 2) {
    //     if ($el < 15)
    //         break;
    //     if ($el % 2 == 0)
    //         continue;
    //     echo $el . "<br>";
    // }

    // ========== Использование циклов в массивах ==========

    // $list = ["Anna", "Roma", "Sveta", "Masha"];

    // for ($i = 0; $i < count($list); $i++) {
    //     echo "Element $i: $list[$i] <br>";
    // }

    // ========== Цикл foreach ==========
    $user = ["name" => "Anna", "age" => 14, "size" => "M", "hobby" => "sport"];


    // foreach ($user as $key => $value) {
    //     echo "Key: $key. Value: $value.<br>"; //Для перебора массива через foreach 1.названия массива что перебираем 2. называем переменную для ключа и 3. называем переменную для значения
    // }

    $array = [1, 4, 5, 6, 7, 8, 91];
    // foreach ($array as $key => $value) {
    //     echo "$key: $value<br>";
    // };

    ?>

</body>
<?php
// Подключаем footer
require "./sections/footer.php";
?>

</html>
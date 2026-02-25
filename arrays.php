<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARRAYS</title>
</head>

<body>
    <?php
    $title = "Arrays";
    // Подключаем header
    require "./sections/header.php";
    ?>
    <h1>ARRAYS</h1>
    <?php
    //================================= ARRAYS =================================

    //========== Одномерный Array ==========

    // $numbers = array(4, 7, 12, -45, 17, 2); //создание массива
    // echo $numbers[0] . "<br>"; //Вывод одного значения массива указываем его индекс. Индекс начинается с 0
    // $numbers[5] = 13; //Замена одного любого значения в массиве по инднксу.
    // echo $numbers[5] . "<br>";
    // /////////////////////////////////////////////////////////////////////////////
    // $array = [4, 6, "8", 0.4, true, "c"]; //создание массива второй способ
    // $array[4] = "false";
    // echo $array[4] . "<br>";

    //========== Ассоциативный Array или Обьект ==========

    // $user = ["name" => "Anna", "age" => 14, "size" => "M", "hobby" => "sport"]; //Создание массива по принцепу КЛЮЧ - ЗНАЧЕНИЕ
    // $user["name"] = "Lila"; //Переназначение значения у ключа name
    // echo $user["name"] . "<br>"; // Вывод

    //========== Многомерные Array ==========
    // $matrix = [
    //     [1, 5, 81, 90],
    //     ["Marina", "Anna", "Sasha"],
    //     ["C", "B", "A"],
    // ];

    // echo $matrix[1][0] . "<br>"; //Вывод любого элемента из любого массива который есть в глобальном. Первым выбираем index массива вторым выбираем index элемента в том массиве.
    // $matrix[1][0] = "Ira"; //Изминение выбраного значения
    // echo $matrix[1][0] . "<br>";
    ?>
</body>
<?php
// Подключаем footer
require "./sections/footer.php";
?>

</html>
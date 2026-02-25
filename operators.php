<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPERATORS</title>
</head>
<?php
$title = "Operators";
// Подключаем header
require "./sections/header.php";
?>
<h1>Operators Page</h1>

<?php
//========== Оператор if() / if() else ==========
$a = 5;
$str = "Hello!";

// if ($a >= 5) {
//     echo '$a >= 5';
// };

//========== if() else ==========

// if ($str != "Hello!") {
//     echo 'First';
// } else if ($a == 5) {
//     $res = 'Second';
//     echo $res;

//     if ($str == "Hello") {
//         echo "<br>Yes";
//     }
// } else if ($a > 34) {
//     echo '$a > 34';
// } else {
//     echo 'Else';
// }

//========== Оператор || (или) ==========

// $isWeatherGood = true;

// if ($str == "Hello" || $isWeatherGood != false) { //Важно что бы хотя бы одно условие было верным
//     echo 'The weather is bad<br>';
// } else {
//     echo 'The weather is good<br>';
// }

// //========== Оператор && (и) ==========

// if ($str == "Hello" && $isWeatherGood != false) { //Важно что бы оба условие было верными
//     echo 'The weather is bad<br>';
// } else {
//     echo 'The weather is good<br>';
// }

//========== Оператор Switch-case ==========

/* В отличии от оператора if() / if() else 
    он позволяет проверить одну переменную на множество ее значений
    */

// $x = 170;

// switch ($x) {
//     case 5:
//         echo "Var:5";
//         break;
//     case 7:
//         echo "Var:7";
//         break;
//     case 10:
//         echo "Var:10";
//         break;
//     case 1:
//         echo "Var:1";
//         break;
//     default:
//         echo "Number not found";
//         break;
// }


?>
<?php
// Подключаем footer
require "./sections/footer.php";
?>

</html>
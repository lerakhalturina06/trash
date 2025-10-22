<?php
$dayNumber = rand(1, 7);
echo "Сегодня: ";
switch ($dayNumber) {
    case 1:
        echo "Понедельник - начало недели";
        break;
    case 2:
        echo "Вторник";
        break;
    case 3:
        echo "Среда - маленькая пятница!";
        break;
    case 4:
        echo "Четверг";
        break;
    case 5:
        echo "Пятница - ура!";
        break;
    case 6:
        echo "Суббота - выходной!";
        break;
    case 7:
        echo "Воскресенье - отдыхаем";
        break;
}
?>
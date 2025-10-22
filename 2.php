<?php

$grade = 5;

echo "Оценка: " . $grade . "\n";
if ($grade == 4 || $grade == 5) {
    echo "Это неплохо";
} else if ($grade >= 1 && $grade <= 3) {
    echo "Это можно улучшить";
} else {
    echo "Некорректная оценка! Должна быть от 1 до 5";
}
?>
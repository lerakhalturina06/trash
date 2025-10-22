<?php
$age = 25;

if ($age <= 12) {
    echo "Ребёнок";
} elseif ($age >= 13 && $age <= 17) {
    echo "Подросток";
} elseif ($age >= 18 && $age <= 64) {
    echo "Взрослый";
} else {
    echo "Пожилой";
}
?>
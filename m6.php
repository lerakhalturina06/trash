<?php
$temperatures = array(68, 70, 72, 58, 60, 79, 82, 73, 75, 77, 73, 58, 63, 79, 78, 68, 72, 73, 80, 79, 68, 72, 75, 77, 73, 78, 82, 85, 89, 83);

// Средняя температура
$average = array_sum($temperatures) / count($temperatures);

// Пять самых высоких температур
rsort($temperatures);
$warmest = array_slice($temperatures, 0, 5);

// Пять самых низких температур
sort($temperatures);
$coldest = array_slice($temperatures, 0, 5);

echo "Средняя высокая температура: " . round($average, 1) . "&deg;F<br>";
echo "Пять самых высоких температур: " . implode("&deg;F, ", $warmest) . "&deg;F<br>";
echo "Пять самых низких температур: " . implode("&deg;F, ", $coldest) . "&deg;F";
?>
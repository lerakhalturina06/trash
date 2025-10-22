<?php
$cities = array('Москва', 'Киев', 'Минск', 'Токио', 'Мехико', 'Нью-Йорк', 'Сеул', 'Шанхай', 'Лагос', 'Каир', 'Лондон');

echo "Исходный массив: ";
foreach ($cities as $city) {
    echo $city . ", ";
}
echo "<br>";

sort($cities);
echo "<ul>";
foreach ($cities as $city) {
    echo "<li>$city</li>";
}
echo "</ul>";

$newCities = array('Астана', 'Кишинев', 'Душанбе', 'Баку');
$cities = array_merge($cities, $newCities);
sort($cities);

echo "<ul>";
foreach ($cities as $city) {
    echo "<li>$city</li>";
}
echo "</ul>";
?>
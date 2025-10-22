<?php
$citiesCountries = array(
    'Япония' => 'Токио',
    'Мексика' => 'Мехико',
    'США' => 'Нью-Йорк',
    'Индия' => 'Мумбаи',
    'Корея' => 'Сеул',
    'Китай' => 'Шанхай',
    'Нигерия' => 'Лагос',
    'Аргентина' => 'Буэнос-Айрес',
    'Египет' => 'Каир',
    'Англия' => 'Лондон'
);

// Безопасная проверка метода запроса
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['city'])) {
    $selectedCity = $_POST['city'];
    $country = array_search($selectedCity, $citiesCountries);
    
    if ($country !== false) {
        echo "<p><strong>$selectedCity</strong> находится в <strong>$country</strong></p>";
    } else {
        echo "<p>Город не найден</p>";
    }
    echo "<hr>";
}
?>

<form method="post">
    <label>Выберите город:</label><br>
    <select name="city">
        <?php foreach ($citiesCountries as $country => $city): ?>
            <option value="<?php echo $city; ?>"><?php echo $city; ?></option>
        <?php endforeach; ?>
    </select>
    <input type="submit" value="Отправить">
</form>
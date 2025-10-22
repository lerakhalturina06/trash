<?php
// Безопасная проверка метода запроса
$requestMethod = isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET';

if ($requestMethod === 'POST') {
    // Получаем данные из формы
    $city = isset($_POST['city']) ? htmlspecialchars($_POST['city']) : '';
    $month = isset($_POST['month']) ? htmlspecialchars($_POST['month']) : '';
    $year = isset($_POST['year']) ? htmlspecialchars($_POST['year']) : '';
    $weather = isset($_POST['weather']) ? $_POST['weather'] : array();
    
    // Выводим результат
    echo "<h3>Результат:</h3>";
    echo "В городе <strong>$city</strong> в месяце <strong>$month</strong> в году <strong>$year</strong> вы наблюдали следующую погоду:";
    
    if (!empty($weather)) {
        echo "<ul>";
        foreach ($weather as $condition) {
            $safe_condition = htmlspecialchars($condition);
            echo "<li>$safe_condition</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>Нет выбранных погодных условий</p>";
    }
    
    // Кнопка для возврата
    echo '<br><a href="' . htmlspecialchars($_SERVER['PHP_SELF']) . '">Вернуться к форме</a>';
    echo "<hr>";
}
?>

<form method="post">
    Город: <input type="text" name="city" value="<?php echo isset($_POST['city']) ? htmlspecialchars($_POST['city']) : ''; ?>"><br>
    Месяц: <input type="text" name="month" value="<?php echo isset($_POST['month']) ? htmlspecialchars($_POST['month']) : ''; ?>"><br>
    Год: <input type="text" name="year" value="<?php echo isset($_POST['year']) ? htmlspecialchars($_POST['year']) : ''; ?>"><br>
    
    Погодные условия:<br>
    <input type="checkbox" name="weather[]" value="дождь" <?php echo (isset($_POST['weather']) && in_array('дождь', $_POST['weather'])) ? 'checked' : ''; ?>> Дождь<br>
    <input type="checkbox" name="weather[]" value="солнце" <?php echo (isset($_POST['weather']) && in_array('солнце', $_POST['weather'])) ? 'checked' : ''; ?>> Солнце<br>
    <input type="checkbox" name="weather[]" value="облака" <?php echo (isset($_POST['weather']) && in_array('облака', $_POST['weather'])) ? 'checked' : ''; ?>> Облака<br>
    <input type="checkbox" name="weather[]" value="холодно" <?php echo (isset($_POST['weather']) && in_array('холодно', $_POST['weather'])) ? 'checked' : ''; ?>> Холодно<br>
    <input type="checkbox" name="weather[]" value="тепло" <?php echo (isset($_POST['weather']) && in_array('тепло', $_POST['weather'])) ? 'checked' : ''; ?>> Тепло<br>
    <input type="checkbox" name="weather[]" value="снег" <?php echo (isset($_POST['weather']) && in_array('снег', $_POST['weather'])) ? 'checked' : ''; ?>> Снег<br>
    <input type="checkbox" name="weather[]" value="ветер" <?php echo (isset($_POST['weather']) && in_array('ветер', $_POST['weather'])) ? 'checked' : ''; ?>> Ветер<br>
    
    <input type="submit" value="Отправить">
</form>
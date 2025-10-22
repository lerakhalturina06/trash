<?php
session_start();

if (!isset($_SESSION['transport'])) {
    $_SESSION['transport'] = array('автомобиль', 'самолет', 'паром', 'метро');
}

// Используем оператор объединения с null для безопасной проверки
$request_method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($request_method == 'POST') {
    if (isset($_POST['new_transport']) && !empty(trim($_POST['new_transport']))) {
        $newItems = explode(',', $_POST['new_transport']);
        foreach ($newItems as $item) {
            $item = trim($item);
            if (!empty($item) && !in_array($item, $_SESSION['transport'])) {
                $_SESSION['transport'][] = $item;
            }
        }
    }
}

$transport = $_SESSION['transport'];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Виды транспорта</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { margin: 15px 0; padding: 10px; background-color: #f5f5f5; }
        input[type="text"] { padding: 5px; margin: 0 10px; }
        input[type="submit"] { padding: 5px 15px; background-color: #4CAF50; color: white; border: none; cursor: pointer; }
        input[type="submit"]:hover { background-color: #45a049; }
        ul { list-style-type: disc; margin-left: 20px; }
    </style>
</head>
<body>
    <h1>Виды транспорта для путешествий</h1>
    
    <p>Путешествовать можно по городу, стране или миру. Вот список некоторых распространенных видов транспорта:</p>
    <ul>
    <?php foreach ($transport as $item): ?>
        <li><?php echo htmlspecialchars($item); ?></li>
    <?php endforeach; ?>
    </ul>

    <form method="post">
        Добавить виды транспорта (через запятую): 
        <input type="text" name="new_transport">
        <input type="submit" value="Добавить">
    </form>

    <form method="post">
        Добавить еще один вид транспорта: 
        <input type="text" name="new_transport">
        <input type="submit" value="Добавить">
    </form>

    <!-- Форма для очистки списка -->
    <form method="post">
        <input type="hidden" name="reset" value="1">
        <input type="submit" value="Сбросить список к исходному" style="background-color: #f44336;">
    </form>

    <?php
    // Обработка сброса списка
    if ($request_method == 'POST' && isset($_POST['reset'])) {
        $_SESSION['transport'] = array('автомобиль', 'самолет', 'паром', 'метро');
        echo "<script>window.location.href = window.location.href.split('?')[0];</script>";
    }
    ?>
</body>
</html>
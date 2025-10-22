<?php
$citiesData = array(
    array('Город', 'Страна', 'Континент'),
    array('Токио', 'Япония', 'Азия'),
    array('Мехико', 'Мексика', 'Северная Америка'),
    array('Нью-Йорк', 'США', 'Северная Америка'),
    array('Мумбаи', 'Индия', 'Азия'),
    array('Сеул', 'Корея', 'Азия'),
    array('Шанхай', 'Китай', 'Азия'),
    array('Лагос', 'Нигерия', 'Африка'),
    array('Буэнос-Айрес', 'Аргентина', 'Южная Америка'),
    array('Каир', 'Египет', 'Африка'),
    array('Лондон', 'Великобритания', 'Европа')
);
?>

<style type="text/css">
td, th {width: 8em; border: 1px solid black; padding-left: 4px;}
th {text-align:center;}
table {border-collapse: collapse; border: 1px solid black;}
</style>

<table>
    <tr>
        <th><?php echo $citiesData[0][0]; ?></th>
        <th><?php echo $citiesData[0][1]; ?></th>
        <th><?php echo $citiesData[0][2]; ?></th>
    </tr>
    <?php for ($i = 1; $i < count($citiesData); $i++): ?>
    <tr>
        <?php foreach ($citiesData[$i] as $value): ?>
        <td><?php echo $value; ?></td>
        <?php endforeach; ?>
    </tr>
    <?php endfor; ?>
</table>
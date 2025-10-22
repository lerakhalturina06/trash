<?php
$multiCity = array(
    array('Город' => 'Токио', 'Страна' => 'Япония', 'Континент' => 'Азия'),
    array('Город' => 'Мехико', 'Страна' => 'Мексика', 'Континент' => 'Северная Америка'),
    array('Город' => 'Нью-Йорк', 'Страна' => 'США', 'Континент' => 'Северная Америка'),
    array('Город' => 'Мумбаи', 'Страна' => 'Индия', 'Континент' => 'Азия'),
    array('Город' => 'Сеул', 'Страна' => 'Корея', 'Континент' => 'Азия'),
    array('Город' => 'Шанхай', 'Страна' => 'Китай', 'Континент' => 'Азия'),
    array('Город' => 'Лагос', 'Страна' => 'Нигерия', 'Континент' => 'Африка'),
    array('Город' => 'Буэнос-Айрес', 'Страна' => 'Аргентина', 'Континент' => 'Южная Америка'),
    array('Город' => 'Каир', 'Страна' => 'Египет', 'Континент' => 'Африка'),
    array('Город' => 'Лондон', 'Страна' => 'Великобритания', 'Континент' => 'Европа')
);
?>

<style type="text/css">
td, th {width: 8em; border: 1px solid black; padding-left: 4px;}
th {text-align:center;}
table {border-collapse: collapse; border: 1px solid black;}
</style>

<table>
    <tr>
        <?php foreach ($multiCity[0] as $key => $value): ?>
        <th><?php echo $key; ?></th>
        <?php endforeach; ?>
    </tr>
    <?php for ($i = 0; $i < count($multiCity); $i++): ?>
    <tr>
        <?php foreach ($multiCity[$i] as $value): ?>
        <td><?php echo $value; ?></td>
        <?php endforeach; ?>
    </tr>
    <?php endfor; ?>
</table>
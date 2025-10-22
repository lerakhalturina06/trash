<?php
$currency = "EUR";

switch ($currency) {
    case "EUR":
        echo "Курс EUR: 98.5 руб.";
        break;
    case "USD":
        echo "Курс USD: 92.3 руб.";
        break;
    case "RUB":
        echo "Курс RUB: 1 руб.";
        break;
    default:
        echo "Валюта не найдена";
}
?>
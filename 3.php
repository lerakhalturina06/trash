<?php
$score = 85;

echo "Баллы студента: " . $score . "\n";

if ($score >= 90 && $score <= 100) {
    echo "Оценка: A";
} elseif ($score >= 80 && $score <= 89) {
    echo "Оценка: B";
} elseif ($score >= 70 && $score <= 79) {
    echo "Оценка: C";
} elseif ($score >= 60 && $score <= 69) {
    echo "Оценка: D";
} elseif ($score >= 0 && $score < 60) {
    echo "Оценка: F";
} else {
    echo "Некорректные баллы! Должны быть от 0 до 100";
}
?>
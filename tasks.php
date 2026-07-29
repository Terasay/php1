<?php

$task = $argv[1] ?? null;

switch ($task) {

    case 1:
        // Задание 1
        $a = 10;
        $b = 2;

        echo "Сумма: " . ($a + $b) . PHP_EOL;
        echo "Разность: " . ($a - $b) . PHP_EOL;
        echo "Произведение: " . ($a * $b) . PHP_EOL;
        echo "Частное: " . ($a / $b) . PHP_EOL;
        break;

    case 2:
        // Задание 2
        $c = 10;
        $d = 5;

        $res = $c + $d;
        echo $res . PHP_EOL;
        break;

    case 3:
        // Задание 3
        $a = 1;
        $b = 2;
        $c = 3;

        echo $a + $b + $c . PHP_EOL;
        break;

    case 4:
        // Задание 4
        $a = 10;
        $b = 5;

        $c = $a - $b;
        $d = 7;

        $res = $c + $d;

        echo $res . PHP_EOL;
        break;

    default:
        echo "Использование: php tasks.php [номер задания]" . PHP_EOL;
        echo "Доступные задания: 1, 2, 3, 4" . PHP_EOL;
}

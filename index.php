<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Массивы</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background-color: #f9f9f9;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background-color: #fff;
            padding: 25px;
            border: 1px solid #000;
        }
        .block {
            border: 1px solid #000;
            padding: 15px 20px;
            margin-bottom: 20px;
            background-color: #fff;
        }
        h2 {
            margin-top: 0;
            font-size: 18px;
            color: #000;
        }
        .array-x {
            border: 1px solid #000;
        }
        .array-y {
            border: 1px solid #000;
        }
        .result-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .result-list li {
            padding: 4px 0;
            border-bottom: 1px solid #eee;
            font-family: monospace;
            font-size: 14px;
        }
        .result-list li:last-child {
            border-bottom: none;
        }
        .empty-message {
            color: #000;
            font-style: italic;
        }
    </style>
</head>
<body>
<div class="container">
    <h1 style="text-align: center; margin-top: 0;">Массивы</h1>

    <?php

    $n = 20;
    $X = [];
    for ($i = 0; $i < $n; $i++) {
        $X[] = rand(1, 100);
    }

    function isPrime($num) {
        if ($num < 2) {
            return false;
        }
        for ($i = 2; $i * $i <= $num; $i++) {
            if ($num % $i == 0) {
                return false;
            }
        }
        return true;
    }

    $Y = [];
    foreach ($X as $value) {
        if (isPrime($value)) {
            $Y[] = $value;
        }
    }

    rsort($Y);
    array_splice($Y, 0, 5);

    echo "<div class='block array-x'>";
    echo "<h2>Исходный массив X (n = $n):</h2>";
    echo "<p style='margin: 0; font-size: 16px;'>" . implode(", ", $X) . "</p>";
    echo "</div>";

    echo "<div class='block array-y'>";
    echo "<h2>Массив Y (простые числа после удаления 5 наибольших):</h2>";
    if (empty($Y)) {
        echo "<p class='empty-message'>Массив Y пуст.</p>";
    } else {
        echo "<ul class='result-list'>";
        foreach ($Y as $value) {
            echo "<li>" . $value . " (десятичная) = " . decbin($value) . " (двоичная)</li>";
        }
        echo "</ul>";
    }
    echo "</div>";
    ?>
</div>
</body>
</html>
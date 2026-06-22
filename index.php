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


echo "<h2>Исходный массив X:</h2>";
echo implode(", ", $X);

echo "<h2>Массив Y (простые числа после удаления 5 наибольших):</h2>";
if (empty($Y)) {
    echo "Массив Y пуст.";
} else {
    echo "<ul>";
    foreach ($Y as $value) {
        echo "<li>" . $value . " (десятичная) = " . decbin($value) . " (двоичная)</li>";
    }
    echo "</ul>";
}
?>
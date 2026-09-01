<?php
// Вказуємо, що ми виводимо JSON-документ з правильним кодуванням
header('Content-Type: application/json; charset=utf-8');

// Безпечне отримання параметрів
$firstNumber = isset($_GET['firstNumber']) ? $_GET['firstNumber'] : null;
$secondNumber = isset($_GET['secondNumber']) ? $_GET['secondNumber'] : null;

$arr = array();

// Валідація даних на сервері
if (!is_numeric($firstNumber) || !is_numeric($secondNumber)) {
    $arr['error'] = 'Обидва параметри мають бути числами!';
} elseif ((float)$secondNumber == 0) {
    $arr['error'] = 'Ділення на нуль неможливе!';
} else {
    // Обчислюємо результат
    $result = (float)$firstNumber / (float)$secondNumber;
    $arr['response'] = $result;
}

// Повертаємо JSON
echo json_encode($arr);
?>
<?php
// Вказуємо, що ми виводимо XML-документ
header('Content-Type: text/xml; charset=utf-8');

// Отримуємо дані з POST-запиту
$firstNumber = isset($_POST['firstNumber']) ? $_POST['firstNumber'] : null;
$secondNumber = isset($_POST['secondNumber']) ? $_POST['secondNumber'] : null;

// Створюємо новий XML-документ
$dom = new DOMDocument('1.0', 'UTF-8');
$response = $dom->createElement('response');
$dom->appendChild($response);

// Перевірка на коректність та ділення на нуль
if (!is_numeric($firstNumber) || !is_numeric($secondNumber)) {
    $response->appendChild($dom->createElement('status', 'error'));
    $response->appendChild($dom->createElement('message', 'Обидва параметри мають бути числами!'));
} elseif ((float)$secondNumber == 0) {
    $response->appendChild($dom->createElement('status', 'error'));
    $response->appendChild($dom->createElement('message', 'Ділення на нуль неможливе!'));
} else {
    // Обчислюємо результат
    $result = (float)$firstNumber / (float)$secondNumber;
    $response->appendChild($dom->createElement('status', 'success'));
    $response->appendChild($dom->createElement('message', (string)$result));
}

// Виводимо рядок XML
echo $dom->saveXML();
?>
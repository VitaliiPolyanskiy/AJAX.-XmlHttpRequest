<?php
header('Content-Type: text/xml; charset=utf-8');

$firstNumber = isset($_GET['firstNumber']) ? $_GET['firstNumber'] : null;
$secondNumber = isset($_GET['secondNumber']) ? $_GET['secondNumber'] : null;

$dom = new DOMDocument('1.0', 'UTF-8');
$response = $dom->createElement('response');
$dom->appendChild($response);

// Перевірка коректності переданих даних
if (!is_numeric($firstNumber) || !is_numeric($secondNumber)) {
    $response->appendChild($dom->createElement('status', 'error'));
    $response->appendChild($dom->createElement('message', 'Обидва параметри мають бути числами!'));
} elseif ((float)$secondNumber == 0) {
    $response->appendChild($dom->createElement('status', 'error'));
    $response->appendChild($dom->createElement('message', 'Ділення на нуль неможливе!'));
} else {
    $result = (float)$firstNumber / (float)$secondNumber;
    $response->appendChild($dom->createElement('status', 'success'));
    $response->appendChild($dom->createElement('message', (string)$result));
}

echo $dom->saveXML();
?>
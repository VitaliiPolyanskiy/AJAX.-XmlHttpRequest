<?php
// Вказуємо, що ми виводимо JSON-документ
header('Content-Type: application/json; charset=utf-8');

// Отримуємо дані[cite: 18]
$login = isset($_POST['login']) ? $_POST['login'] : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

$arr = array();
// Записуємо отримані дані в масив
$arr['login'] = htmlspecialchars($login);
$arr['password'] = htmlspecialchars($password);

// Повертаємо дані у форматі JSON
echo json_encode($arr);
?>
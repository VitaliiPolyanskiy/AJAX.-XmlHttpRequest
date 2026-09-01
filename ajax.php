<?php
    // Безпечно отримуємо змінні з POST-запиту
    $login = isset($_POST['login']) ? $_POST['login'] : '';
    $pass = isset($_POST['password']) ? $_POST['password'] : '';
    
    // Перевіряємо логін та пароль на збіг[cite: 20]
    if($login == "user" && $pass == "qwerty"){
        // Повертаємо повідомлення про успіх
        echo "<span class='success'>Авторизація пройшла успішно</span>";
    }
    else{
        // Повертаємо повідомлення про помилку
        echo "<span class='error'>Невірно введено логін або пароль</span>";
    }
?>
<?php
    $first_name = !empty($_POST['first_name']) ? $_POST['first_name'] : 'Фамилия не введена!';
    $email = !empty($_POST['email']) ? $_POST['email'] : 'Почта не введена!';
    $password = !empty($_POST['password']) ? $_POST['password'] : 'Пароль не введён!';
    $password_again = !empty($_POST['password_again']) ? $_POST['password_again'] : 'Пароль не подтвержден!';
    
    if($password != $password_again)
    {
        echo "Пароли не совпадают!!";
        exit;
    }
    if($first_name == 'Лобова' and $password == '12345'){
        header('Location: calculate.php');
        exit;
    }
    else{
        echo "Неправильно!!!";
    }
?>

<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['login']) && isset($_POST['password'])) {
        $login = $_POST['login'];
        $password = $_POST['password'];

        include_once('../core/initialize.php');
        $users = new User($db);

        $existing_user = $users->check_user_login($login);

        if ($existing_user->rowCount() > 0) {
            $row = $existing_user->fetch(PDO::FETCH_ASSOC);
            
            $password = md5($password);
            if ($row['password'] == $password) {
                $_SESSION['login'] = $login;
                $_SESSION['email'] = $row['email'];
                header("Location: /home");
                exit;
            } else {
                $message = "Неправильний пароль";
                header("Location: /signin.php?message=" . urlencode($message));
                exit;
            }
        } else {
            $message = "Користувача з таким логіном не знайдено";
            header("Location: /signin.php?message=" . urlencode($message));
            exit;
        }
    } else {
        $message = "Не всі необхідні дані були передані для входу";
        header("Location: /signin.php?message=" . urlencode($message));
        exit;
    }
} else {
    $message = "Помилка: дані форми не були передані методом POST";
    header("Location: /signin.php?message=" . urlencode($message));
    exit;
}
?>
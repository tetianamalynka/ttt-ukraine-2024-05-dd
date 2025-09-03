<?php
session_start();

include_once('../core/initialize.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['login']) && !empty($_POST['password']) && !empty($_POST['email'])) {
        $login = $_POST['login'];
        $password = $_POST['password'];
        $email = $_POST['email'];

        $password = md5($password);

        $user = new User($db);

        $login_user = $user->check_user_login($login);
        $email_user = $user->check_user_email($email);

        if ($login_user->rowCount() > 0) {
            $message = "Користувач з таким логіном вже існує.";
            header("Location: /registration?message=" . urlencode($message));
            exit;
        } else if ($email_user->rowCount() > 0) { 
            $message = "Користувач з такою електронною поштою вже існує.";
            header("Location: /registration?message=" . urlencode($message));
            exit;
        } else {
            $result = $user->new_user($login, $password, $email);

            if ($result) {
                echo "Користувач успішно зареєстрований.";
                $_SESSION['login'] = $login;
                $_SESSION['email'] = $email;
                header("Location: /home");
                exit;
            } else {
                $message = "Помилка при реєстрації користувача. Будь ласка, спробуйте ще раз.";
                header("Location: /registration?message=" . urlencode($message));
                exit;
            }
        }
    } else {
        $message = "Заповніть всі поля";
        header("Location: /registration?message=" . urlencode($message));
        exit;
    }
} else {
    $message = "Помилка роботи сайту";
    header("Location: /registration?message=" . urlencode($message));
    exit;
}
?>
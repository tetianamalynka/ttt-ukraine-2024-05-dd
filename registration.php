<?php
session_start();

if (isset($_SESSION['login'])) {
    header("Location: /home.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time to travel - Реєстрація</title>
    <link rel="stylesheet" href="css/cssRegSig.css">
    <link rel="stylesheet" href="css/header.css">
</head>
<body>
    
    <?php 
    require_once ('blocks/header.php'); 
    ?>

    <br><br><br>

    <section>
        <h3>Реєстрація</h3>
        <form action="users/registration_check.php" method="post">
            <input type="text" name="login" placeholder="Логін">
            <input type="password" name="password" placeholder="Пароль">
            <input type="email" name="email" placeholder="Електронна пошта">
            <br><br>
            <p class="answer"><?php echo isset($_GET['message']) ? $_GET['message'] : ''; ?></p>
            <br>
            <input type="submit" value="Реєстрація">
            
        </form>
    </section>

    <br><br><br>

    <?php 
    require_once ('blocks/footer.php'); 
    ?>
    
</body>
</html>

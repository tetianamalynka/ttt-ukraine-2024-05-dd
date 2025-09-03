<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: /signin");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time to travel | home</title>
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/sidebar.css">
    <link rel="stylesheet" href="../css/home.css">
</head>
<body>
    
    <?php 
    require_once ('../blocks/header_main.php'); 
    ?>
<!-- Тут має бути привітання -->

    <section>
<div class ="sidebar">
        <a href = '/home'> <p>Головна</p> </a>
        <a href = '/home/travel'> <p>В подорож!</p> </a>
        <a href = '/home/alltravel'> <p>Всі події</p> </a>
        <a href = '/home/allquiz'> <p>Вікторини</p> </a>
        <a href = '/home/about'> <p>Про нас</p> </a>
</div>
</section>

    <?php 
    require_once ('../blocks/footer.php'); 
    ?>

</body>
</html>
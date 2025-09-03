<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time to travel | let`s go!</title>
    <link rel="stylesheet" href="../css/header.css"> 
    <link rel="stylesheet" href="../css/travel.css"> 
</head>
<body>
    
<?php 
    require_once ('../blocks/header_main.php'); 
    ?>

<br><br><br>

<section>
        <h3>Куди відправимось сьогодні?</h3>
        <form action="/home/resulttravel" method="post">
            <label for="year">Рік подорожі:</label>
            <select name="year" id="year">
                <?php
                for ($i = 0; $i <= date('Y'); $i++) {
                    echo "<option value=\"$i\">$i</option>";
                }
                ?>
            </select>
            <br>
            <label for="region">Область України:</label>
            <select name="region" id="region">
            <option value="1">АР Крим</option>
        <option value="2">Вінницька</option>
        <option value="3">Волинська</option>
        <option value="4">Дніпропетровська</option>
        <option value="5">Донецька</option>
        <option value="6">Житомирська</option>
        <option value="7">Закарпатська</option>
        <option value="8">Запорізька</option>
        <option value="9">Івано-Франківська</option>
        <option value="10">Київська</option>
        <option value="11">Кіровоградська</option>
        <option value="12">Луганська</option>   
        <option value="13">Львівська</option>
        <option value="14">Миколаївська</option>
        <option value="15">Одеська</option>
        <option value="16">Полтавська</option>
        <option value="17">Рівненська</option>
        <option value="18">Сумська</option>
        <option value="19">Тернопільська</option>
        <option value="20">Харківська</option>
        <option value="21">Херсонська</option>
        <option value="22">Хмельницька</option>
        <option value="23">Черкаська</option>
        <option value="24">Чернівецька</option>
        <option value="25">Чернігівська</option>
        <option value="26">Вся Україна</option>
            </select>
            <br><br><br>
            <input type="submit" value="В подорож!">
        </form>
    </section>

    <br><br><br>

<a href="/home"> 
    <button class="button"> Повернутися назад </button>
</a>

    <br><br><br><br>

    <?php 
    require_once ('../blocks/footer.php'); 
    ?>

</body>
</html>

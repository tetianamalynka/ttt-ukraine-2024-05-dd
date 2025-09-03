<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time to travel | new event</title>
    <link rel="stylesheet" href="../css/header.css"> 
    <link rel="stylesheet" href="../css/travel.css"> 
</head>
<body>
<?php 
    require_once ('../blocks/header_main.php'); 
    ?>

<br><br><br>

    <h2>Додати подію</h2>
    <form action="/home/addevent" method="post" enctype="multipart/form-data">
        <label for="title">Назва події:</label><br>
        <input type="text" id="title" name="title"><br><br>
        
        <label for="year_begin">Початковий рік:</label><br>
        <input type="number" id="year_begin" name="year_begin"><br><br>

        <label for="year_end">Кінцевий рік:</label><br>
        <input type="number" id="year_end" name="year_end"><br><br>

        <label for="region">Область:</label><br>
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
        </select><br><br>

        <label for="event_text">Текст події:</label><br>
        <textarea id="event_text" name="event_text" rows="4" cols="50"></textarea><br><br>

        <label for="images">Зображення:</label><br>
        <input type="file" id="images" name="images[]" multiple><br><br>

        <input type="submit" value="Додати подію">
    </form>

    <div class="separator-line"></div>

<a href="/home"> 
    <button class="button"> Повернутися назад </button>
</a>

<br><br><br><br>

<?php 
    require_once ('../blocks/footer.php'); 
    ?>
</body>
</html>
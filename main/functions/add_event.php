<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time to travel | add event</title>
    <link rel="stylesheet" href="../css/header.css"> 
    <link rel="stylesheet" href="../css/travel.css"> 
</head>
<body>
    
<?php 
    require_once ('../../blocks/header_main.php'); 
    ?>


<br><br><br>

<?php

include_once('../../core/initialize.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['title']) && isset($_POST['year_begin']) && isset($_POST['year_end']) && isset($_POST['region'])) {
        $title = $_POST['title'];
        $year_begin = !empty($_POST['year_begin']) ? $_POST['year_begin'] : null;
        $year_end = !empty($_POST['year_end']) ? $_POST['year_end'] : null;
        $region = $_POST['region'];

        if ($year_begin === null && $year_end === null) {
            echo "Будь ласка, введіть хоча б один рік.";
            exit; 
        }

        if ($year_end === null) {
            $year_end = $year_begin;
        } elseif ($year_begin === null) {
            $year_begin = $year_end;
        }

        $sql = "INSERT INTO events (title, year_begin, year_end, id_region) VALUES (:title, :year_begin, :year_end, :region)";
        
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':year_begin', $year_begin);
        $stmt->bindParam(':year_end', $year_end);
        $stmt->bindParam(':region', $region);

        if ($stmt->execute()) {
            $event_id = $db->lastInsertId();

            if (isset($_POST['event_text']) && !empty($_POST['event_text'])) {
                $event_text = $_POST['event_text'];
                $sql_text = "INSERT INTO bodies (id_event, text, id_region) VALUES (:event_id, :text, :region)";
                $stmt_text = $db->prepare($sql_text);
                $stmt_text->bindParam(':event_id', $event_id); 
                $stmt_text->bindParam(':text', $event_text);
                $stmt_text->bindParam(':region', $region);
                $stmt_text->execute();
                $id_body = $db->lastInsertId();
            }

            $targetDirectory = "images/";

if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
    foreach ($_FILES['images']['name'] as $key => $name) {
        $tmp_name = $_FILES['images']['tmp_name'][$key];
        $targetPath = $targetDirectory . basename($name);
        
        if (move_uploaded_file($tmp_name, $targetPath)) {
            $image_data = file_get_contents($targetPath);
            $image_type = mime_content_type($targetPath);

            $sql_image = "INSERT INTO pictures (id_event, id_body, name_picture, image_data, image_type, id_region) VALUES (:event_id, :id_body, :name_picture, :image_data, :image_type, :region)";
            $stmt_image = $db->prepare($sql_image);
            $stmt_image->bindParam(':event_id', $event_id);
            $stmt_image->bindParam(':id_body', $id_body); 
            $stmt_image->bindParam(':name_picture', $name);
            $stmt_image->bindParam(':image_data', $image_data, PDO::PARAM_LOB);
            $stmt_image->bindParam(':image_type', $image_type);
            $stmt_image->bindParam(':region', $region);
            $stmt_image->execute();
        } else {
            echo "Помилка під час завантаження зображення.";
        }
    }
}
            echo "Дані успішно додані.";
        } else {
            echo "Помилка під час вставки події.";
        }
    } else {
        echo "Будь ласка, заповніть всі поля.";
    }
}
?>
<div class="separator-line"></div>

<footer> 
    <div class="button-container">
        <a href="/home/newevent"> 
            <button class="button">Повернутися до створення події</button>
        </a>

        <a href="/home"> 
            <button class="button">Повернутися на головну</button>
        </a>
    </div>
</footer>
<br><br><br><br>

<?php 
    require_once ('../../blocks/footer.php'); 
    ?>

</body>
</html>
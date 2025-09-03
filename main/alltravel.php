<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time to travel | all travel</title>
    <link rel="stylesheet" href="../css/header.css"> 
    <link rel="stylesheet" href="../css/travel.css"> 
</head>
<body>

<?php 
    require_once ('../blocks/header_main.php'); 
    ?>


<br><br>

<?php

include_once('../core/initialize.php');

$event = new Event($db);

$result = $event->get_all_events();

if ($result->rowCount() > 0) {
    while($row = $result->fetch(PDO::FETCH_ASSOC)) {
        echo "<br><h2 style='text-align: center;'>" . $row["title"]. "</h2><br>";
        
        $body_result = $event->get_all_bodies();
        while($body_row = $body_result->fetch(PDO::FETCH_ASSOC)) {
            if ($body_row['id_event'] == $row['id']) {
                echo "<p>" . $body_row["text"]. "</p><br>";
                
                $picture_result = $event->get_all_pictures();
                while($picture_row = $picture_result->fetch(PDO::FETCH_ASSOC)) {
                    if ($picture_row['id_body'] == $body_row['id']) {
                        echo "<img src='/main/functions/images/" . $picture_row["name_picture"]. "' alt='' style='width: 30%; display: block; margin: 0 auto;'><br><br>";

                    }
                }
            }
        }
        
        echo "<hr>";
    }
} else {
    echo "0 результатів";
}

?>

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


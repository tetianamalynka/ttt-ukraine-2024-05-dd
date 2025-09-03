<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time to travel | all quiz</title>
    <link rel="stylesheet" href="../css/header.css"> 
    <link rel="stylesheet" href="../css/travel.css"> 
    
</head>
<body>

<?php 
    require_once ('../blocks/header_main.php'); 
?>
<br><br>
<h2 style='text-align: center;'>Список вікторин</h2>
<br>

<?php
include_once('../core/initialize.php');

$sql = "SELECT quizes.*, regions.name AS region_name FROM quizes LEFT JOIN regions ON quizes.id_region = regions.id";
$stmt = $db->prepare($sql);
$stmt->execute();
$quizes = $stmt->fetchAll();

if ($quizes) {
    foreach ($quizes as $quiz) {
        echo '<div class="quiz-container">';
        echo '<h3>' . $quiz['name'] . '</h3>';
        echo '<p>Рік: ' . $quiz['year_begin'] . ' - ' . $quiz['year_end'] . '</p>';
        echo '<p>Область: ' . $quiz['region_name'] . '</p>';
        echo '<a href="/home/passingquiz?id=' . $quiz['id'] . '">Пройти вікторину</a>';
        echo '</div>';
        echo '<div class="separator-line"></div>'; 
    }
} else {
    echo '<p>На даний момент відсутні вікторини.</p>';
}
?>
<footer> 
<a href="/home"> 
    <button class="button"> Повернутися назад </button>
</a>
</footer> 

<?php 
    require_once ('../blocks/footer.php'); 
?>

</body>
</html>

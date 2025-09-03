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
    <title>Time to travel | travel result</title>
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

$login = $_SESSION['login'];
$stmt_get_user_id = $db->prepare("SELECT id FROM users WHERE login = :login");
$stmt_get_user_id->bindParam(':login', $login);
$stmt_get_user_id->execute();
$user_info = $stmt_get_user_id->fetch(PDO::FETCH_ASSOC);
$user_id = $user_info['id'];

$event = new Event($db);

if(isset($_POST['year'])) {
    $year = $_POST['year'];

    if(isset($_POST['region'])) {
        $region = $_POST['region'];

        if ($region == 26) {
            $result = $event->get_events_by_year($year);
        } else {
            $result = $event->get_events_by_year_and_region($year, $region);
        }

        if ($result->rowCount() > 0) {
            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                echo "<h2 style='text-align: center;'>" . $row["title"]. "</h2><br>";
                
                $body_result = $event->get_all_bodies();
                while($body_row = $body_result->fetch(PDO::FETCH_ASSOC)) {
                    if ($body_row['id_event'] == $row['id']) {
                        echo "<p>" . $body_row["text"]. "</p><br>";
                        
                        $picture_result = $event->get_all_pictures();
                        while($picture_row = $picture_result->fetch(PDO::FETCH_ASSOC)) {
                            if ($picture_row['id_body'] == $body_row['id']) {
                                echo "<img src='/main/functions/images/" . $picture_row["name_picture"]. "' alt=''>";
                            }
                        }
                    }
                }
                
                        // Перевірка наявності досягнень, які відповідають умовам для події та регіону
        $achievement_query = $db->prepare("SELECT * FROM achievements WHERE id_event = :event_id AND id_region = :region_id");
        $achievement_query->bindParam(":event_id", $row['id']);
        $achievement_query->bindParam(":region_id", $region);
        $achievement_query->execute();

        while($achievement_row = $achievement_query->fetch(PDO::FETCH_ASSOC)) {
            // Перевірка, чи користувач ще не має цього досягнення
            $user_achievement_query = $db->prepare("SELECT * FROM user_achievement WHERE id_achievement = :achievement_id AND id_user = :user_id");
            $user_achievement_query->bindParam(":achievement_id", $achievement_row['id']);
            $user_achievement_query->bindParam(":user_id", $user_id);
            $user_achievement_query->execute();

            if ($user_achievement_query->rowCount() == 0) {
                // Якщо користувач ще не отримував це досягнення, то додаємо його
                $add_achievement_query = $db->prepare("INSERT INTO user_achievement (id_achievement, id_user, receipt_date_achievement) VALUES (:achievement_id, :user_id, :receipt_date)");
                $add_achievement_query->bindParam(":achievement_id", $achievement_row['id']);
                $add_achievement_query->bindParam(":user_id", $user_id);
                $add_achievement_query->bindValue(":receipt_date", date("Y-m-d H:i:s"));
                $add_achievement_query->execute();

                echo "<h3>Ви отримали досягнення: " . $achievement_row['name'] . "</h3>";
            }
        }


                echo "<hr>";
            }
        } else {
            echo "<h3> 0 результатів </h3>";
        }
    } else {
        echo "Введіть регіон";
    }
} else {
    echo "Введіть рік";
}



if (isset($_POST['year']) && isset($_POST['region'])) {
    $year = $_POST['year'];
    $region = $_POST['region'];

    if ($region == 26) {
        $quizes = $db->query("SELECT * FROM quizes WHERE year_begin <= $year AND year_end >= $year")->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $quizes = $db->query("SELECT * FROM quizes WHERE year_begin <= $year AND year_end >= $year AND (id_region = $region OR id_region = 26)")->fetchAll(PDO::FETCH_ASSOC);
    }

    if (!empty($quizes)) {
        echo "<h2 style='text-align: center;'>Вікторини</h2>";
        foreach ($quizes as $quiz) {
            echo "<div>";
            echo "<h3>" . $quiz['name'] . "</h3>";
            echo "<a href='/home/passingquiz?id=" . $quiz['id'] . "'>Пройти вікторину</a>";
            echo "</div>";
        }
    } else {
        echo "<h3>Немає доступних вікторин для цього року та області.</h3>";
    }
}
?>

<div class="separator-line"></div>

<footer> 
    <div class="button-container">
        <a href="/home/travel"> 
            <button class="button"> Продовжити подорож </button>
        </a>

        <a href="/home"> 
            <button class="button"> Повернутися на головну </button>
        </a>
    </div>
</footer>

<br><br><br><br>

<?php 
    require_once ('../../blocks/footer.php'); 
?>

</body>
</html>

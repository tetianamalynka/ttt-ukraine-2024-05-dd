<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: /signin");
    exit;
}

include_once('../core/initialize.php');

$login = $_SESSION['login'];
$stmt_get_user_id = $db->prepare("SELECT id FROM users WHERE login = :login");
$stmt_get_user_id->bindParam(':login', $login);
$stmt_get_user_id->execute();
$user_info = $stmt_get_user_id->fetch(PDO::FETCH_ASSOC);
$user_id = $user_info['id'];

$stmt_get_user_quizzes = $db->prepare("SELECT quizes.name AS quiz_name, user_quiz.receipt_date 
                                      FROM user_quiz 
                                      INNER JOIN quizes ON user_quiz.id_quiz = quizes.id 
                                      WHERE user_quiz.id_user = :user_id");
$stmt_get_user_quizzes->bindParam(':user_id', $user_id);
$stmt_get_user_quizzes->execute();
$user_quizzes = $stmt_get_user_quizzes->fetchAll(PDO::FETCH_ASSOC);

$stmt_get_user_achievements = $db->prepare("SELECT achievements.name AS achievement_name, user_achievement.receipt_date_achievement
                                            FROM user_achievement 
                                            INNER JOIN achievements ON user_achievement.id_achievement = achievements.id 
                                            WHERE user_achievement.id_user = :user_id");
$stmt_get_user_achievements->bindParam(':user_id', $user_id);
$stmt_get_user_achievements->execute();
$user_achievements = $stmt_get_user_achievements->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time to travel | account</title>
    <link rel="stylesheet" href="../css/header.css"> 
    <link rel="stylesheet" href="../css/travel.css"> 
</head>
<body>

<?php 
    require_once ('../blocks/header_main.php'); 
?>

<br><br><br>

<h2 style="text-align: center;">Ваш кабінет <?php echo $_SESSION['login'] ?>!</h2>
    


<p>Отримані досягнення:</p>

<ul>
    <?php foreach ($user_achievements as $achievement): ?>
        <li><?php echo $achievement['achievement_name']; ?> - <?php echo $achievement['receipt_date_achievement']; ?></li>
    <?php endforeach; ?>
</ul>

<p>Пройдені вікторини:</p>

<ul>
    <?php foreach ($user_quizzes as $quiz): ?>
        <li><?php echo $quiz['quiz_name']; ?> - <?php echo $quiz['receipt_date']; ?></li>
    <?php endforeach; ?>
</ul>
<div class="separator-line"></div>

<form method="post" action="main/functions/logout.php">
    <button type="submit" class="logout-button">Вихід з акаунту</button>
</form>

<br><br><br>

<?php 
    require_once ('../blocks/footer.php'); 
?>

</body>
</html>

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
    <title>Time to travel | result quiz</title>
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
    if (isset($_POST['quiz_id'])) {
        $user_answers = $_POST;
        $quiz_id = $user_answers['quiz_id'];

        $sql_correct_answers = "SELECT questions.id AS question_id, questions.name AS question, 
                                answers.id AS answer_id, answers.name AS answer
                                FROM questions
                                INNER JOIN answers ON answers.id_question = questions.id
                                WHERE questions.id_quiz = :quiz_id AND answers.correct = 1";
        $stmt_correct_answers = $db->prepare($sql_correct_answers);
        $stmt_correct_answers->bindParam(':quiz_id', $quiz_id);
        $stmt_correct_answers->execute();
        $correct_answers_db = $stmt_correct_answers->fetchAll(PDO::FETCH_ASSOC);

        $max_correct_answer = 0;
        $correct_answers_count = 0;
        foreach ($correct_answers_db as $correct_answer) {
            $question_id = $correct_answer['question_id'];
            $answer_id = $correct_answer['answer_id'];
            $user_answer_id = $user_answers['question_'.$question_id];
            
            $max_correct_answer++;

            if ($user_answer_id == $answer_id) {
                $correct_answers_count++;
            }
        }
    }
}

if (isset($correct_answers_count)) {
    echo "<h2>Результати</h2>";
    echo "<p>Кількість правильних відповідей: $correct_answers_count</p>";
    echo "<p>Максимальна оцінка: $max_correct_answer</p>";
    echo "<br>";

$login = $_SESSION['login'];
$stmt_get_user_id = $db->prepare("SELECT id FROM users WHERE login = :login");
$stmt_get_user_id->bindParam(':login', $login);
$stmt_get_user_id->execute();
$user_info = $stmt_get_user_id->fetch(PDO::FETCH_ASSOC);
$user_id = $user_info['id'];

$stmt_get_region = $db->prepare("SELECT id_region FROM quizes WHERE id = :quiz_id");
$stmt_get_region->bindParam(':quiz_id', $quiz_id);
$stmt_get_region->execute();
$quiz_info = $stmt_get_region->fetch(PDO::FETCH_ASSOC);
$id_region = $quiz_info['id_region'];

$stmt_check_user_quiz = $db->prepare("SELECT * FROM user_quiz WHERE id_quiz = :quiz_id AND id_user = :user_id");
$stmt_check_user_quiz->bindParam(':quiz_id', $quiz_id);
$stmt_check_user_quiz->bindParam(':user_id', $user_id);
$stmt_check_user_quiz->execute();
$user_quiz_exists = $stmt_check_user_quiz->fetch(PDO::FETCH_ASSOC);

if (($correct_answers_count / $max_correct_answer) >= 0.8)
{
    if (!$user_quiz_exists) {
    $receipt_date = date('Y-m-d H:i:s'); 

    $stmt_add_user_quiz = $db->prepare("INSERT INTO user_quiz (id_quiz, id_user, id_region, receipt_date) VALUES (:quiz_id, :user_id, :id_region, :receipt_date)");
    $stmt_add_user_quiz->bindParam(':quiz_id', $quiz_id);
    $stmt_add_user_quiz->bindParam(':user_id', $user_id);
    $stmt_add_user_quiz->bindParam(':id_region', $id_region);
    $stmt_add_user_quiz->bindParam(':receipt_date', $receipt_date);
    $stmt_add_user_quiz->execute();

    echo ("Нова пройдена вікторина!");
}else{
    echo ("Вікторина вже була пройдена!");
}}else{
    echo ("Вікторина не пройдена!");
}
    echo "<div class='separator-line'></div>";
    echo "<h3 style='text-align: center;'>Правильні відповіді на питання:</h3>";
    foreach ($correct_answers_db as $correct_answer) {
        echo "<p><strong>Питання:</strong> {$correct_answer['question']}</p>";
        echo "<p><strong>Відповідь:</strong> {$correct_answer['answer']}</p>";
        echo "<br>";
    }
}
?>


<div class="separator-line"></div>
<footer> 
    <div class="button-container">
        <a href="/home/allquiz"> 
            <button class="button"> Переглянути вікторини </button>
        </a>

        <a href="/home"> 
            <button class="button"> Повернутися на головну </button>
        </a>
    </div>
</footer>


<?php 
    require_once ('../../blocks/footer.php'); 
    ?>

</body>
</html>
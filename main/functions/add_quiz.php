<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time to travel | add quiz</title>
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
    if (!empty($_POST['name']) && isset($_POST['year_begin']) && isset($_POST['year_end']) && isset($_POST['region'])) {
        $name = $_POST['name'];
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

        $sql = "INSERT INTO quizes (name, year_begin, year_end, id_region) VALUES (:name, :year_begin, :year_end, :region)";
        
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':year_begin', $year_begin);
        $stmt->bindParam(':year_end', $year_end);
        $stmt->bindParam(':region', $region);

        if ($stmt->execute()) {
            $quiz_id = $db->lastInsertId();

            if (isset($_POST['questions']) && !empty($_POST['questions'])) {
                foreach ($_POST['questions'] as $index => $question) {
                    $sql_question = "INSERT INTO questions (id_quiz, id_region, name) VALUES (:quiz_id, :region, :question)";
                    $stmt_question = $db->prepare($sql_question);
                    $stmt_question->bindParam(':quiz_id', $quiz_id);
                    $stmt_question->bindParam(':region', $region);
                    $stmt_question->bindParam(':question', $question);
                    $stmt_question->execute();
                    $question_id = $db->lastInsertId();

                    if (isset($_POST['answers'][$index]) && !empty($_POST['answers'][$index])) {
                        foreach ($_POST['answers'][$index] as $answer_index => $answer) {
                            $correct_answer = intval($_POST['correct'][$index]) - 1; // Зменшуємо на 1 для коректності
                            $correct = ($correct_answer == $answer_index) ? 1 : 0;
                            $sql_answer = "INSERT INTO answers (id_quiz, id_question, id_region, name, correct) VALUES (:quiz_id, :question_id, :region, :answer, :correct)";
                            $stmt_answer = $db->prepare($sql_answer);
                            $stmt_answer->bindParam(':quiz_id', $quiz_id);
                            $stmt_answer->bindParam(':question_id', $question_id);
                            $stmt_answer->bindParam(':region', $region);
                            $stmt_answer->bindParam(':answer', $answer);
                            $stmt_answer->bindParam(':correct', $correct);
                            $stmt_answer->execute();
                        }
                    }
                }
            }

            echo "Вікторина успішно додана.";
        } else {
            echo "Помилка під час додавання вікторини.";
        }
    } else {
        echo "Будь ласка, заповніть всі поля.";
    }
}
?>

<div class="separator-line"></div>

<footer> 
    <div class="button-container">
        <a href="/home/newquiz"> 
            <button class="button"> Повернутися до створення вікторини </button>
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


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time to travel | passing quiz</title>
    <link rel="stylesheet" href="../css/header.css"> 
    <link rel="stylesheet" href="../css/travel.css"> 
</head>
<body>

<?php 
    require_once ('../blocks/header_main.php'); 
    ?>
<br>
<?php
include_once('../core/initialize.php');

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $quiz_id = $_GET['id'];

    $sql_quiz = "SELECT * FROM quizes WHERE id = :quiz_id";
    $stmt_quiz = $db->prepare($sql_quiz);
    $stmt_quiz->bindParam(':quiz_id', $quiz_id);
    $stmt_quiz->execute();
    $quiz = $stmt_quiz->fetch();

    $sql_questions = "SELECT * FROM questions WHERE id_quiz = :quiz_id";
    $stmt_questions = $db->prepare($sql_questions);
    $stmt_questions->bindParam(':quiz_id', $quiz_id);
    $stmt_questions->execute();
    $questions = $stmt_questions->fetchAll();
}

if ($quiz && $questions) {
?>
    <h2><?php echo $quiz['name']; ?></h2>
    <form action="/home/resultquiz" method="post">
        <input type="hidden" name="quiz_id" value="<?php echo $quiz_id; ?>">
        <?php foreach ($questions as $question) { ?>
            <div>
                <p><?php echo $question['name']; ?></p>
                <?php
                $sql_answers = "SELECT * FROM answers WHERE id_question = :question_id";
                $stmt_answers = $db->prepare($sql_answers);
                $stmt_answers->bindParam(':question_id', $question['id']);
                $stmt_answers->execute();
                $answers = $stmt_answers->fetchAll();

                foreach ($answers as $answer) {
                ?>
                    <input type="radio" id="answer_<?php echo $answer['id']; ?>" name="question_<?php echo $question['id']; ?>" value="<?php echo $answer['id']; ?>">
                    <label for="answer_<?php echo $answer['id']; ?>"><?php echo $answer['name']; ?></label><br>
                <?php } ?>
            </div>
        <?php } ?>
        <br>
        <input type="submit" value="Відправити відповіді">
    </form>
<?php
} else {
    echo '<p>Вікторина не знайдена.</p>';
}
?>

<div class="separator-line"></div>

<a href="/home/allquiz"> 
    <button class="button"> Переглянути вікторини </button>
</a>

<br><br>

<a href="/home"> 
    <button class="button"> Повернутися назад </button>
</a>

<?php 
    require_once ('../blocks/footer.php'); 
    ?>

</body>
</html>

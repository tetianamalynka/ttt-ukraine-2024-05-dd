<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time to travel | new quiz</title>
    <link rel="stylesheet" href="../css/header.css"> 
    <link rel="stylesheet" href="../css/travel.css"> 
</head>
<body>
<?php 
    require_once ('../blocks/header_main.php'); 
    ?>

<br><br><br>

    <h2>Додати вікторину</h2>
    <form action="/home/addquiz" method="post">
        <label for="name">Назва вікторини:</label><br>
        <input type="text" id="name" name="name" required><br><br>
        <label for="year_begin">Початковий рік:</label><br>
        <input type="number" id="year_begin" name="year_begin" required><br><br>

        <label for="year_end">Кінцевий рік:</label><br>
        <input type="number" id="year_end" name="year_end" required><br><br>

        <label for="region">Область:</label><br>
        <select name="region" id="region" required>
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

        <div id="questions-container"> 
            <div class="question">
                <label for="question">Питання:</label><br>
                <textarea name="questions[]" rows="4" cols="50" required></textarea><br><br>

                <label for="answer1">Відповідь 1:</label><br>
                <input type="text" name="answers[0][]" required><br><br>

                <label for="answer2">Відповідь 2:</label><br>
                <input type="text" name="answers[0][]" required><br><br>

                <label for="answer3">Відповідь 3:</label><br>
                <input type="text" name="answers[0][]" required><br><br>

                <label for="answer4">Відповідь 4:</label><br>
                <input type="text" name="answers[0][]" required><br><br>

                <label for="correct">Правильна відповідь (номер відповіді, починаючи з 1):</label><br>
                <input type="number" name="correct[]" min="1" required><br><br>
            </div>
        </div>
        <button type="button" id="add-question-btn">Додати питання</button>

        <script>
            document.getElementById('add-question-btn').addEventListener('click', function() {
                var questionDiv = document.createElement('div');
                questionDiv.classList.add('question');

                questionDiv.innerHTML = `
                    <hr>
                    <label for="question">Питання:</label><br>
                    <textarea name="questions[]" rows="4" cols="50" required></textarea><br><br>

                    <label for="answer1">Відповідь 1:</label><br>
                    <input type="text" name="answers[${document.querySelectorAll('.question').length}][]" required><br><br>

                    <label for="answer2">Відповідь 2:</label><br>
                    <input type="text" name="answers[${document.querySelectorAll('.question').length}][]" required><br><br>

                    <label for="answer3">Відповідь 3:</label><br>
                    <input type="text" name="answers[${document.querySelectorAll('.question').length}][]" required><br><br>

                    <label for="answer4">Відповідь 4:</label><br>
                    <input type="text" name="answers[${document.querySelectorAll('.question').length}][]" required><br><br>

                    <label for="correct">Правильна відповідь (номер відповіді, починаючи з 1):</label><br>
                    <input type="number" name="correct[]" min="1" required><br><br>
                `;

                document.getElementById('questions-container').appendChild(questionDiv);
            });
        </script>
        <br><br>
        <input type="submit" value="Додати вікторину">
    </form>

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

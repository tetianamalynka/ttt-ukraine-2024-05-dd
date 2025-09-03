<?php
session_start();

if (isset($_SESSION['login'])) {
    header("Location: /home");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time to travel</title>
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/home.css">
</head>
<body>
    
    <?php 
    require_once ('blocks/header.php'); 
    ?>
   

    <br><br><br>

    <section>
    <div class="content" style="max-width: 800px; margin: 0 auto;">
    <h1 style="text-align: center; color: #f5f1ed;">Подорож по часу в Україні</h1>
    <p style="margin-top: 20px; color: #f5f1ed; font-size: 1.1em;">
        Наш сайт - ваша віртуальна путівка через історію та події України. Відкрийте для себе цікаві факти та важливі події, які відбувалися у різні періоди часу та на різних територіях України.
    </p>
    <br><br>
    <h2 style="color: #f5f1ed;">Що ви знатимете про наш сайт:</h2>
    <br>
    <ol style="color: #f5f1ed; padding-left: 40px;">
        <li style="margin-bottom: 10px;">Історичні події за регіонами та роками: Ви можете обрати область та рік і дізнатися, що траплялося в цей період у вибраній локації. Відкрийте для себе цікаві факти та важливі події, які вплинули на розвиток регіону.</li>
        <li style="margin-bottom: 10px;">Вікторина про історію України: Покажіть свої знання та відчуйте себе справжнім істориком, проходячи наші цікаві вікторини. Оберіть область та рік, та випробуйте свою історичну ерудицію.</li>
        <li style="margin-bottom: 10px;">Досягнення та відзнаки: Отримуйте відзнаки та досягнення за успішні відповіді у вікторинах чи внесення нових подій. Покажіть свою експертизу та станьте справжнім історичним ентузіастом.</li>
        <li style="margin-bottom: 10px;">Додавання подій та вікторин: Ми цінуємо вашу участь! Додавайте свої власні історичні події чи створюйте вікторини для інших користувачів. Ваш внесок робить наш сайт більш різноманітним та цікавим.</li>
        <li>Особистий кабінет: У вашому особистому кабінеті зберігаються всі ваші досягнення та відзнаки. Стежте за своїм прогресом та насолоджуйтеся подорожжю крізь історію України.</li>
    </ol>
    
    <br><br>
    <p style="color: #f5f1ed; font-size: 1.1em;">Приєднуйтесь до нас і відкрийте для себе захопливий світ минулого України!</p>
</div>







    </section>

    <br><br><br>

    <?php 
    require_once ('blocks/footer.php'); 
    ?>

</body>
</html>
<?php

$db_user = 'root';
$db_password = '';
$db_name = 'tttukraine';
$db_host = '127.0.0.1';

try {
    $db = new PDO ('mysql:host=' . $db_host . ';dbname=' . $db_name . ';charset=utf8', $db_user, $db_password);
    $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    $db->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, true);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Помилка з'єднання: " . $e->getMessage());
}

define ('APP_NAME', 'PHP REST API TEMPLATE');

?>
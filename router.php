<?php

$request = $_SERVER['REQUEST_URI'];
echo $_SERVER['REQUEST_URI'];

switch ($request) {
    case '/main':
        require __DIR__ . '/main/main.php';
        exit;
        break;

    case '/':
        require __DIR__ . '/index.php';
        exit;
        break;

    case '/about':
        require __DIR__ . '/about.php';
        exit;
        break;

    default:
        http_response_code(404); 
        echo "Page not found";
        break;
}

?>
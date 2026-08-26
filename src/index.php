<?php
// src/index.php

date_default_timezone_set('America/Manaus');

spl_autoload_register(function ($class_name) {
    $paths = [
        __DIR__ . '/Controllers/',
        __DIR__ . '/Domain/Entities/',
        __DIR__ . '/Domain/ValueObjects/'
    ];
    foreach ($paths as $path) {
        $file = $path . $class_name . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestMethod = $_SERVER['REQUEST_METHOD'];

switch ($requestUri) {
    case '/':
    case '/login':
        require __DIR__ . '/Views/login.html';
        break;

    case '/api/identify':
        if ($requestMethod === 'POST') {
            $controller = new AuthController();
            $controller->identify();
        } else {
            http_response_code(405);
            echo json_encode(["message" => "Método não permitido."]);
        }
        break;

    case '/api/verify':
        if ($requestMethod === 'POST') {
            $controller = new AuthController();
            $controller->verify2FA();
        } else {
            http_response_code(405);
            echo json_encode(["message" => "Método não permitido."]);
        }
        break;

    case '/dashboard':
        echo "<h1>Bem-vindo ao Sistema Corporativo Zentic!</h1><p>Sessão validada com duplo fator (2FA).</p>";
        break;

    default:
        http_response_code(404);
        echo "Página não encontrada.";
        break;
}

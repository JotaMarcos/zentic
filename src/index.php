<?php
// src/index.php

date_default_timezone_set('America/Manaus');

spl_autoload_register(function ($class_name) {
    // Trata namespaces para extrair apenas o nome da classe final
    $class_name = basename(str_replace('\\', '/', $class_name));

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

    case '/register':
        require __DIR__ . '/Views/register.html';
        break;

    case '/api/register':
        header('Content-Type: application/json');
        if ($requestMethod === 'POST') {
            $controller = new AuthController();
            $controller->register();
        } else {
            http_response_code(405);
            echo json_encode(["message" => "Método não permitido."]);
        }
        break;

    case '/api/identify':
        header('Content-Type: application/json');
        if ($requestMethod === 'POST') {
            $controller = new AuthController();
            $controller->identify();
        } else {
            http_response_code(405);
            echo json_encode(["message" => "Método não permitido."]);
        }
        break;

    case '/api/verify':
        header('Content-Type: application/json');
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
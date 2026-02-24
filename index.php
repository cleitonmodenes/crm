<?php

// Inicia a sessão para controle de autenticação e persistência de dados entre requisições
session_start(); 

/**
 * Autoload de classes.
 * Esta função é registrada para carregar automaticamente arquivos de classes
 * quando elas forem instanciadas, evitando o uso manual de require/include.
 * 
 * - Divide o nome da classe por "\" para suportar namespaces.
 * - Obtém o nome final da classe.
 * - Verifica se o arquivo existe na pasta 'controllers' ou 'models' e o inclui.
 */
spl_autoload_register(function ($class) {
    $parts = explode('\\', $class); // Suporte a namespaces
    $name = array_pop($parts); // Obtém o nome da classe

    // Verifica se a classe está na pasta de controladores
    if (file_exists(__DIR__ . '/controllers/' . $name . '.php')) {
        require_once __DIR__ . '/controllers/' . $name . '.php';

    // Verifica se a classe está na pasta de modelos
    } elseif (file_exists(__DIR__ . '/models/' . $name . '.php')) {
        require_once __DIR__ . '/models/' . $name . '.php';
    }
});

// Inclui o arquivo de configuração do banco de dados
require_once __DIR__ . '/config/database.php'; 

/**
 * Captura o caminho da URL requisitada.
 * Remove a parte do domínio e parâmetros, deixando apenas o caminho.
 * Exemplo: '/login?user=admin' se torna 'login'
 */
$requestUri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

/**
 * Roteamento básico da aplicação.
 * Direciona a requisição para o controlador e método correspondente com base na URL.
 * Se a rota não for reconhecida, exibe a página de erro 404.
 */
switch ($requestUri) {
    // Página inicial (suporta '/' ou URL vazia)
    case '':
    case '/':
        $controller = new HomeController();
        $controller->index();
        break;

    // Página inicial acessada via '/home'
    case 'home':
        $controller = new HomeController();
        $controller->index();
        break;
    
    // Rota para criar um novo usuário
    case 'novouser':
        $controller = new AuthController();
        $controller->criaruser();
        break;

    // Página de novo usuário
    case 'novouser':
        $controller = new AuthController();
        $controller->criaruser();
        break;
    // Rota para login do usuário
    case 'login':
        $controller = new AuthController();
        $controller->login();
        break;
    // Página de login
    case 'login':
        $controller = new AuthController();
        $controller->login();
        break;

    // Rota para logout do usuário
    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;

    // Página protegida do dashboard (requer autenticação)
    case 'dashboard':
        $controller = new DashboardController();
        $controller->dashboard();
        break;

    // Rota não reconhecida: retorna erro 404
    default:
        header("HTTP/1.0 404 Not Found"); // Define cabeçalho HTTP de erro
        include __DIR__ . '/views/404.php'; // Exibe página personalizada de erro
        break;
}

?>
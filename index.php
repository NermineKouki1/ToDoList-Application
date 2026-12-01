<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/models/Task.php';
require_once __DIR__ . '/app/controllers/TaskController.php';

$action = $_GET['action'] ?? 'index';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$routes = [
    'index' => ['GET', 'index'],
    'add' => ['POST', 'add'],
    'edit' => ['GET', 'edit'],
    'update' => ['POST', 'update'],
    'toggle' => ['POST', 'toggle'],
    'delete' => ['POST', 'delete'],
];

if (!is_string($action) || !isset($routes[$action]) || $routes[$action][0] !== $method) {
    http_response_code(404);
    $pageTitle = 'Page introuvable';
    $content = '<section class="panel"><h2>Page introuvable</h2><p>La page demandée n’existe pas.</p><a class="button button-primary" href="index.php?action=index">Retour à la liste</a></section>';
    require __DIR__ . '/app/views/layout.php';
    exit;
}

$controller = new TaskController(new Task(Database::getConnection()));
$controller->{$routes[$action][1]}();

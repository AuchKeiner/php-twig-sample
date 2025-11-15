<?php

declare(strict_types=1);

// Main entry point for all requests
// Routes to: api.php for /api, admin.php for /admin, or pages/* for regular requests

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Core\Request;
use App\Core\Response;

// Load environment variables
if (file_exists(__DIR__ . '/../.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
    $dotenv->load();
}

// Error handling in production
if (($_ENV['APP_ENV'] ?? 'production') === 'production') {
    error_reporting(0);
    ini_set('display_errors', '0');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
}

// Set error handler for production
set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    if (($_ENV['APP_DEBUG'] ?? false) === 'true') {
        return false; // Let PHP handle it
    }

    error_log("Error [{$errno}]: {$errstr} in {$errfile}:{$errline}");
    http_response_code(500);
    echo 'Internal Server Error';
    exit;
});

// Create router instance
$router = new Router(Request::uri());

// Handle assets (CSS, JS, images, etc.)
if ($router->isAssetRequest()) {
    $filePath = __DIR__ . $router->getRequestUri();
    Response::asset($filePath);
}

// Route to API handler
if ($router->isApiRequest()) {
    require __DIR__ . '/../api.php';
    exit;
}

// Route to Admin handler
if ($router->isAdminRequest()) {
    require __DIR__ . '/../admin.php';
    exit;
}

// Handle regular page requests
$page = $router->getParam('page', 'home');
$id = $router->getParam('id');
$subpage = $router->getParam('subpage');

// Make router params available as GET parameters for legacy compatibility
if (!empty($router->getParams())) {
    $_GET = array_merge($_GET, $router->getParams());
}

// Load page file
$pageFile = __DIR__ . '/../pages/' . $page . '.php';

if (file_exists($pageFile)) {
    require $pageFile;
} else {
    http_response_code(404);
    echo '<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Seite nicht gefunden</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        h1 { color: #dc3545; }
    </style>
</head>
<body>
    <h1>404 - Seite nicht gefunden</h1>
    <p>Die angeforderte Seite <code>' . htmlspecialchars($page) . '</code> wurde nicht gefunden.</p>
    <p><a href="/">Zurück zur Startseite</a></p>
</body>
</html>';
}

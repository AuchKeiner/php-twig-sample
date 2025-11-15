<?php

declare(strict_types=1);

// Admin handler - all /admin requests are routed here
// Provides admin interface for managing API keys and other settings

use App\Core\Router;
use App\Core\Request;
use App\Core\Response;

// Router is already initialized in index.php
$router = new Router(Request::uri());

// Extract admin path from URI
$uri = $router->getRequestUri();
$adminPath = preg_replace('#^/admin/?#', '', $uri);
$segments = array_filter(explode('/', $adminPath));
$page = $segments[0] ?? 'dashboard';

// Load admin page
$adminFile = __DIR__ . '/admin/' . $page . '.php';

if (file_exists($adminFile)) {
    require $adminFile;
} else {
    http_response_code(404);
    echo '<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - 404</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        h1 { color: #dc3545; }
    </style>
</head>
<body>
    <h1>Admin - Seite nicht gefunden</h1>
    <p>Die Admin-Seite <code>' . htmlspecialchars($page) . '</code> wurde nicht gefunden.</p>
    <p><a href="/admin">Zurück zum Dashboard</a></p>
</body>
</html>';
}

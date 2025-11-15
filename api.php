<?php

declare(strict_types=1);

// API handler - all /api requests are routed here
// Provides JSON responses and requires API key authentication

use App\Core\Router;
use App\Core\Request;
use App\Core\Response;
use App\Core\ApiKeyManager;

// Router is already initialized in index.php
$router = new Router(Request::uri());
$apiKeyManager = new ApiKeyManager();

// Extract API endpoint from URI
$uri = $router->getRequestUri();
$apiPath = preg_replace('#^/api/?#', '', $uri);
$segments = array_filter(explode('/', $apiPath));
$endpoint = $segments[0] ?? '';

// Middleware: Check API key for protected endpoints
$publicEndpoints = ['health', 'status'];

if (!in_array($endpoint, $publicEndpoints, true)) {
    $apiKey = Request::bearerToken() ?? Request::header('X-API-Key');

    if (!$apiKey) {
        Response::unauthorized('API key required. Provide it via Authorization: Bearer {key} or X-API-Key header');
    }

    $keyData = $apiKeyManager->validate($apiKey);

    if (!$keyData) {
        Response::unauthorized('Invalid or inactive API key');
    }

    // Store key data for use in endpoints
    $GLOBALS['api_key_data'] = $keyData;
}

// Route to specific API endpoint
switch ($endpoint) {
    case 'health':
    case 'status':
        Response::success([
            'status' => 'operational',
            'timestamp' => time(),
            'version' => '1.0.0',
        ], 'API is healthy');

    case 'keys':
        // API Key management endpoints
        require __DIR__ . '/src/Api/KeysController.php';
        break;

    case 'example':
        // Example API endpoint
        $data = Request::json() ?? [];

        Response::success([
            'received' => $data,
            'method' => Request::method(),
            'timestamp' => time(),
        ], 'Example API endpoint');

    default:
        Response::notFound('API endpoint not found: ' . $endpoint);
}

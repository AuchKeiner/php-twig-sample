<?php

declare(strict_types=1);

// API Keys Controller - Handles API key management via API

use App\Core\Request;
use App\Core\Response;
use App\Core\ApiKeyManager;

$apiKeyManager = new ApiKeyManager();
$method = Request::method();

// Check permission for API key management
$keyData = $GLOBALS['api_key_data'] ?? null;
if ($keyData && !$apiKeyManager->hasPermission($keyData, 'keys:manage')) {
    Response::forbidden('Insufficient permissions to manage API keys');
}

match ($method) {
    'GET' => handleList($apiKeyManager),
    'POST' => handleCreate($apiKeyManager),
    'DELETE' => handleDelete($apiKeyManager),
    default => Response::error('Method not allowed', 405),
};

function handleList(ApiKeyManager $manager): never
{
    $keys = $manager->list();
    Response::success($keys, 'API keys retrieved successfully');
}

function handleCreate(ApiKeyManager $manager): never
{
    $data = Request::json();

    if (!$data || empty($data['name'])) {
        Response::error('Name is required', 400);
    }

    $permissions = $data['permissions'] ?? [];

    try {
        $result = $manager->generate($data['name'], $permissions);
        Response::success($result, 'API key created successfully', 201);
    } catch (\Exception $e) {
        Response::serverError('Failed to create API key: ' . $e->getMessage());
    }
}

function handleDelete(ApiKeyManager $manager): never
{
    $data = Request::json();

    if (!$data || empty($data['name'])) {
        Response::error('Name is required', 400);
    }

    $deleted = $manager->delete($data['name']);

    if ($deleted) {
        Response::success(null, 'API key deleted successfully');
    } else {
        Response::notFound('API key not found');
    }
}

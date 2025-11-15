<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Response helper class for sending HTTP responses
 */
class Response
{
    /**
     * Send a JSON response
     */
    public static function json(array $data, int $statusCode = 200, array $headers = []): never
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');

        foreach ($headers as $key => $value) {
            header("{$key}: {$value}");
        }

        echo json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    /**
     * Send a success JSON response
     */
    public static function success(mixed $data = null, string $message = 'Success', int $statusCode = 200): never
    {
        self::json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    /**
     * Send an error JSON response
     */
    public static function error(string $message, int $statusCode = 400, mixed $errors = null): never
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        self::json($response, $statusCode);
    }

    /**
     * Send a 404 Not Found response
     */
    public static function notFound(string $message = 'Not Found'): never
    {
        self::error($message, 404);
    }

    /**
     * Send a 401 Unauthorized response
     */
    public static function unauthorized(string $message = 'Unauthorized'): never
    {
        self::error($message, 401);
    }

    /**
     * Send a 403 Forbidden response
     */
    public static function forbidden(string $message = 'Forbidden'): never
    {
        self::error($message, 403);
    }

    /**
     * Send a 500 Internal Server Error response
     */
    public static function serverError(string $message = 'Internal Server Error'): never
    {
        self::error($message, 500);
    }

    /**
     * Send a redirect response
     */
    public static function redirect(string $url, int $statusCode = 302): never
    {
        http_response_code($statusCode);
        header("Location: {$url}");
        exit;
    }

    /**
     * Send HTML response
     */
    public static function html(string $content, int $statusCode = 200): never
    {
        http_response_code($statusCode);
        header('Content-Type: text/html; charset=UTF-8');
        echo $content;
        exit;
    }

    /**
     * Serve an asset file with proper caching headers
     */
    public static function asset(string $filePath): never
    {
        if (!file_exists($filePath)) {
            http_response_code(404);
            exit('File not found');
        }

        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $mimeTypes = [
            'css' => 'text/css',
            'js' => 'application/javascript',
            'json' => 'application/json',
            'webmanifest' => 'application/manifest+json',
            'svg' => 'image/svg+xml',
            'webp' => 'image/webp',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'png' => 'image/png',
            'ico' => 'image/x-icon',
            'mp3' => 'audio/mpeg',
            'ogg' => 'audio/ogg',
            'ttf' => 'font/ttf',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
        ];

        $mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';

        header("Content-Type: {$mimeType}");
        header('Cache-Control: public, max-age=31536000, immutable');
        header('Pragma: public');
        header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 31536000) . ' GMT');

        readfile($filePath);
        exit;
    }
}

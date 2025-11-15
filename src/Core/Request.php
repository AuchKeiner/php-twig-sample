<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Request helper class for accessing HTTP request data
 */
class Request
{
    /**
     * Get a value from $_GET
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return $_GET[$key] ?? $default;
    }

    /**
     * Get a value from $_POST
     */
    public static function post(string $key, mixed $default = null): mixed
    {
        return $_POST[$key] ?? $default;
    }

    /**
     * Get a value from $_SERVER
     */
    public static function server(string $key, mixed $default = null): mixed
    {
        return $_SERVER[$key] ?? $default;
    }

    /**
     * Get request method
     */
    public static function method(): string
    {
        return strtoupper(self::server('REQUEST_METHOD', 'GET'));
    }

    /**
     * Check if request method is GET
     */
    public static function isGet(): bool
    {
        return self::method() === 'GET';
    }

    /**
     * Check if request method is POST
     */
    public static function isPost(): bool
    {
        return self::method() === 'POST';
    }

    /**
     * Check if request method is PUT
     */
    public static function isPut(): bool
    {
        return self::method() === 'PUT';
    }

    /**
     * Check if request method is DELETE
     */
    public static function isDelete(): bool
    {
        return self::method() === 'DELETE';
    }

    /**
     * Get the request URI
     */
    public static function uri(): string
    {
        return self::server('REQUEST_URI', '/');
    }

    /**
     * Get request body as array (for JSON requests)
     */
    public static function json(): ?array
    {
        $content = file_get_contents('php://input');
        if (empty($content)) {
            return null;
        }

        $data = json_decode($content, true);
        return is_array($data) ? $data : null;
    }

    /**
     * Get a header value
     */
    public static function header(string $key): ?string
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $key));
        return self::server($key);
    }

    /**
     * Get bearer token from Authorization header
     */
    public static function bearerToken(): ?string
    {
        $header = self::header('Authorization');
        if ($header && preg_match('/Bearer\s+(.*)$/i', $header, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Get all input data (GET, POST, and JSON)
     */
    public static function all(): array
    {
        $data = array_merge($_GET, $_POST);
        $json = self::json();

        if ($json !== null) {
            $data = array_merge($data, $json);
        }

        return $data;
    }

    /**
     * Check if request is AJAX
     */
    public static function isAjax(): bool
    {
        return self::header('X-Requested-With') === 'XMLHttpRequest';
    }

    /**
     * Get client IP address
     */
    public static function ip(): string
    {
        $keys = ['HTTP_X_FORWARDED_FOR', 'HTTP_CLIENT_IP', 'REMOTE_ADDR'];

        foreach ($keys as $key) {
            $ip = self::server($key);
            if ($ip !== null) {
                return $ip;
            }
        }

        return '0.0.0.0';
    }
}

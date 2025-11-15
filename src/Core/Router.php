<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Router class that handles URL parsing similar to legacy nginx rewrites
 * Supports patterns like:
 * - /page/id/subpage -> ?page=page&id=id&subpage=subpage
 * - /page/id -> ?page=page&id=id
 * - /page -> ?page=page
 */
class Router
{
    private string $requestUri;
    private array $params = [];

    public function __construct(string $requestUri)
    {
        $this->requestUri = $this->normalizeUri($requestUri);
        $this->parse();
    }

    /**
     * Normalize URI by removing query string and trailing slashes
     */
    private function normalizeUri(string $uri): string
    {
        // Remove query string
        $uri = strtok($uri, '?');

        // Remove trailing slash
        $uri = rtrim($uri, '/');

        return $uri ?: '/';
    }

    /**
     * Parse the URI into segments following legacy rewrite rules
     */
    private function parse(): void
    {
        if ($this->requestUri === '/') {
            return;
        }

        // Remove leading slash
        $path = ltrim($this->requestUri, '/');

        // Split into segments
        $segments = explode('/', $path);

        // Apply legacy routing pattern
        if (count($segments) >= 1 && !empty($segments[0])) {
            $this->params['page'] = $segments[0];
        }

        if (count($segments) >= 2 && !empty($segments[1])) {
            $this->params['id'] = $segments[1];
        }

        if (count($segments) >= 3 && !empty($segments[2])) {
            $this->params['subpage'] = $segments[2];
        }
    }

    /**
     * Get a specific parameter
     */
    public function getParam(string $key, mixed $default = null): mixed
    {
        return $this->params[$key] ?? $default;
    }

    /**
     * Get all parameters
     */
    public function getParams(): array
    {
        return $this->params;
    }

    /**
     * Check if this is an API request
     */
    public function isApiRequest(): bool
    {
        return str_starts_with($this->requestUri, '/api');
    }

    /**
     * Check if this is an admin request
     */
    public function isAdminRequest(): bool
    {
        return str_starts_with($this->requestUri, '/admin');
    }

    /**
     * Check if this is an asset request
     */
    public function isAssetRequest(): bool
    {
        $extension = pathinfo($this->requestUri, PATHINFO_EXTENSION);

        $assetExtensions = [
            'css', 'js', 'webmanifest', 'scss', 'map', 'svg',
            'webp', 'jpg', 'jpeg', 'gif', 'png', 'ico',
            'mp3', 'ogg', 'ttf', 'woff', 'woff2'
        ];

        return in_array(strtolower($extension), $assetExtensions, true);
    }

    /**
     * Get the original request URI
     */
    public function getRequestUri(): string
    {
        return $this->requestUri;
    }
}

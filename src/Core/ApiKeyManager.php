<?php

declare(strict_types=1);

namespace App\Core;

/**
 * API Key Manager for creating, validating, and managing API keys
 */
class ApiKeyManager
{
    private string $storagePath;
    private int $keyLength;

    public function __construct(?string $storagePath = null, int $keyLength = 32)
    {
        $this->storagePath = $storagePath ?? __DIR__ . '/../../storage/api-keys';
        $this->keyLength = $keyLength;

        if (!is_dir($this->storagePath)) {
            mkdir($this->storagePath, 0755, true);
        }
    }

    /**
     * Generate a new API key
     */
    public function generate(string $name, array $permissions = []): array
    {
        $key = $this->generateRandomKey();
        $hashedKey = $this->hashKey($key);

        $data = [
            'name' => $name,
            'key_hash' => $hashedKey,
            'permissions' => $permissions,
            'created_at' => date('Y-m-d H:i:s'),
            'last_used_at' => null,
            'is_active' => true,
        ];

        $this->saveKey($hashedKey, $data);

        return [
            'key' => $key,
            'name' => $name,
            'permissions' => $permissions,
            'created_at' => $data['created_at'],
        ];
    }

    /**
     * Validate an API key
     */
    public function validate(string $key): ?array
    {
        $hashedKey = $this->hashKey($key);
        $data = $this->loadKey($hashedKey);

        if ($data === null || !($data['is_active'] ?? false)) {
            return null;
        }

        // Update last used timestamp
        $data['last_used_at'] = date('Y-m-d H:i:s');
        $this->saveKey($hashedKey, $data);

        return $data;
    }

    /**
     * Check if a key has a specific permission
     */
    public function hasPermission(array $keyData, string $permission): bool
    {
        $permissions = $keyData['permissions'] ?? [];

        // Wildcard permission grants all access
        if (in_array('*', $permissions, true)) {
            return true;
        }

        return in_array($permission, $permissions, true);
    }

    /**
     * List all API keys (without actual key values)
     */
    public function list(): array
    {
        $keys = [];
        $files = glob($this->storagePath . '/*.json');

        foreach ($files as $file) {
            $data = json_decode(file_get_contents($file), true);
            if ($data !== null) {
                $keys[] = [
                    'name' => $data['name'],
                    'permissions' => $data['permissions'],
                    'created_at' => $data['created_at'],
                    'last_used_at' => $data['last_used_at'],
                    'is_active' => $data['is_active'],
                ];
            }
        }

        return $keys;
    }

    /**
     * Revoke an API key by name
     */
    public function revoke(string $name): bool
    {
        $files = glob($this->storagePath . '/*.json');

        foreach ($files as $file) {
            $data = json_decode(file_get_contents($file), true);
            if ($data !== null && $data['name'] === $name) {
                $data['is_active'] = false;
                file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
                return true;
            }
        }

        return false;
    }

    /**
     * Delete an API key by name
     */
    public function delete(string $name): bool
    {
        $files = glob($this->storagePath . '/*.json');

        foreach ($files as $file) {
            $data = json_decode(file_get_contents($file), true);
            if ($data !== null && $data['name'] === $name) {
                unlink($file);
                return true;
            }
        }

        return false;
    }

    /**
     * Generate a random API key
     */
    private function generateRandomKey(): string
    {
        return bin2hex(random_bytes($this->keyLength));
    }

    /**
     * Hash an API key for storage
     */
    private function hashKey(string $key): string
    {
        return hash('sha256', $key);
    }

    /**
     * Save key data to storage
     */
    private function saveKey(string $hashedKey, array $data): void
    {
        $filePath = $this->storagePath . '/' . $hashedKey . '.json';
        file_put_contents($filePath, json_encode($data, JSON_PRETTY_PRINT));
    }

    /**
     * Load key data from storage
     */
    private function loadKey(string $hashedKey): ?array
    {
        $filePath = $this->storagePath . '/' . $hashedKey . '.json';

        if (!file_exists($filePath)) {
            return null;
        }

        $data = json_decode(file_get_contents($filePath), true);
        return is_array($data) ? $data : null;
    }
}

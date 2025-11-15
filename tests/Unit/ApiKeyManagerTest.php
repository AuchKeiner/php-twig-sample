<?php

declare(strict_types=1);

use App\Core\ApiKeyManager;

beforeEach(function () {
    $this->testStoragePath = __DIR__ . '/../../storage/test-api-keys';
    if (is_dir($this->testStoragePath)) {
        array_map('unlink', glob($this->testStoragePath . '/*.json'));
        rmdir($this->testStoragePath);
    }
    mkdir($this->testStoragePath, 0755, true);
    $this->manager = new ApiKeyManager($this->testStoragePath);
});

afterEach(function () {
    if (is_dir($this->testStoragePath)) {
        array_map('unlink', glob($this->testStoragePath . '/*.json'));
        rmdir($this->testStoragePath);
    }
});

test('can generate api key', function () {
    $result = $this->manager->generate('Test Key', ['read', 'write']);

    expect($result)->toHaveKeys(['key', 'name', 'permissions', 'created_at'])
        ->and($result['name'])->toBe('Test Key')
        ->and($result['permissions'])->toBe(['read', 'write'])
        ->and($result['key'])->toBeString()
        ->and(strlen($result['key']))->toBeGreaterThan(0);
});

test('can validate valid api key', function () {
    $result = $this->manager->generate('Test Key', ['read']);
    $keyData = $this->manager->validate($result['key']);

    expect($keyData)->not->toBeNull()
        ->and($keyData['name'])->toBe('Test Key')
        ->and($keyData['permissions'])->toBe(['read'])
        ->and($keyData['is_active'])->toBeTrue();
});

test('returns null for invalid api key', function () {
    $keyData = $this->manager->validate('invalid-key-12345');

    expect($keyData)->toBeNull();
});

test('can check permissions', function () {
    $result = $this->manager->generate('Test Key', ['read', 'write']);
    $keyData = $this->manager->validate($result['key']);

    expect($this->manager->hasPermission($keyData, 'read'))->toBeTrue()
        ->and($this->manager->hasPermission($keyData, 'write'))->toBeTrue()
        ->and($this->manager->hasPermission($keyData, 'delete'))->toBeFalse();
});

test('wildcard permission grants all access', function () {
    $result = $this->manager->generate('Admin Key', ['*']);
    $keyData = $this->manager->validate($result['key']);

    expect($this->manager->hasPermission($keyData, 'read'))->toBeTrue()
        ->and($this->manager->hasPermission($keyData, 'write'))->toBeTrue()
        ->and($this->manager->hasPermission($keyData, 'delete'))->toBeTrue()
        ->and($this->manager->hasPermission($keyData, 'anything'))->toBeTrue();
});

test('can list api keys', function () {
    $this->manager->generate('Key 1', ['read']);
    $this->manager->generate('Key 2', ['write']);

    $keys = $this->manager->list();

    expect($keys)->toHaveCount(2)
        ->and($keys[0])->toHaveKeys(['name', 'permissions', 'created_at', 'is_active'])
        ->and($keys[0])->not->toHaveKey('key'); // Should not expose actual keys
});

test('can revoke api key', function () {
    $result = $this->manager->generate('Test Key', ['read']);
    $this->manager->revoke('Test Key');

    $keyData = $this->manager->validate($result['key']);

    expect($keyData)->toBeNull(); // Revoked keys should not validate
});

test('can delete api key', function () {
    $this->manager->generate('Test Key', ['read']);
    $deleted = $this->manager->delete('Test Key');

    expect($deleted)->toBeTrue()
        ->and($this->manager->list())->toHaveCount(0);
});

test('tracks last used timestamp', function () {
    $result = $this->manager->generate('Test Key', ['read']);

    // First validation
    $keyData1 = $this->manager->validate($result['key']);
    expect($keyData1['last_used_at'])->not->toBeNull();

    $firstUsedAt = $keyData1['last_used_at'];

    // Wait a bit
    sleep(1);

    // Second validation
    $keyData2 = $this->manager->validate($result['key']);
    expect($keyData2['last_used_at'])->not->toBe($firstUsedAt);
});

<?php

declare(strict_types=1);

use App\Core\Router;

test('router parses simple page route', function () {
    $router = new Router('/about');

    expect($router->getParam('page'))->toBe('about')
        ->and($router->getParam('id'))->toBeNull()
        ->and($router->getParam('subpage'))->toBeNull();
});

test('router parses page with id', function () {
    $router = new Router('/products/123');

    expect($router->getParam('page'))->toBe('products')
        ->and($router->getParam('id'))->toBe('123')
        ->and($router->getParam('subpage'))->toBeNull();
});

test('router parses page with id and subpage', function () {
    $router = new Router('/products/123/details');

    expect($router->getParam('page'))->toBe('products')
        ->and($router->getParam('id'))->toBe('123')
        ->and($router->getParam('subpage'))->toBe('details');
});

test('router handles trailing slashes', function () {
    $router = new Router('/about/');

    expect($router->getParam('page'))->toBe('about');
});

test('router identifies api requests', function () {
    $router = new Router('/api/health');

    expect($router->isApiRequest())->toBeTrue()
        ->and($router->isAdminRequest())->toBeFalse();
});

test('router identifies admin requests', function () {
    $router = new Router('/admin/dashboard');

    expect($router->isAdminRequest())->toBeTrue()
        ->and($router->isApiRequest())->toBeFalse();
});

test('router identifies asset requests', function () {
    $router = new Router('/css/style.css');

    expect($router->isAssetRequest())->toBeTrue();
});

test('router identifies various asset types', function () {
    $assets = [
        '/css/style.css',
        '/js/app.js',
        '/images/logo.png',
        '/fonts/font.woff2',
        '/icons/icon.svg',
    ];

    foreach ($assets as $asset) {
        $router = new Router($asset);
        expect($router->isAssetRequest())->toBeTrue();
    }
});

test('router handles query strings correctly', function () {
    $router = new Router('/products/123?foo=bar');

    expect($router->getParam('page'))->toBe('products')
        ->and($router->getParam('id'))->toBe('123');
});

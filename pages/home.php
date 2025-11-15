<?php

declare(strict_types=1);

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Legacy Refactor - Startseite</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header>
        <h1>PHP Legacy Refactor Beispiel</h1>
        <nav>
            <a href="/">Home</a>
            <a href="/about">Über</a>
            <a href="/admin">Admin</a>
            <a href="/api/health">API Status</a>
        </nav>
    </header>

    <main>
        <section>
            <h2>Willkommen</h2>
            <p>Dies ist ein Production-Ready Beispielprojekt für die Refaktorierung von PHP Legacy-Projekten.</p>

            <h3>Features:</h3>
            <ul>
                <li>FrankenPHP/Caddy als moderner PHP-Server</li>
                <li>Legacy-kompatibles URL-Routing</li>
                <li>API mit JSON-Responses und API-Key-Authentifizierung</li>
                <li>Admin-Bereich für API-Key-Verwaltung</li>
                <li>Asset-Routing mit Caching-Headers</li>
                <li>PHP-CS-Fixer für Code-Style</li>
                <li>Pest für Testing</li>
            </ul>

            <h3>Routing-Beispiele:</h3>
            <ul>
                <li><code>/</code> → home.php</li>
                <li><code>/about</code> → pages/about.php (page=about)</li>
                <li><code>/products/123</code> → pages/products.php (page=products, id=123)</li>
                <li><code>/products/123/details</code> → pages/products.php (page=products, id=123, subpage=details)</li>
                <li><code>/admin</code> → Admin Dashboard</li>
                <li><code>/api/health</code> → API Health Check</li>
            </ul>
        </section>
    </main>

    <footer>
        <p>&copy; 2024 PHP Legacy Refactor Beispiel</p>
    </footer>

    <script src="/js/app.js"></script>
</body>
</html>

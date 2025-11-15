<?php

declare(strict_types=1);

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Über - PHP Legacy Refactor</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header>
        <h1>Über dieses Projekt</h1>
        <nav>
            <a href="/">Home</a>
            <a href="/about">Über</a>
            <a href="/admin">Admin</a>
            <a href="/api/health">API Status</a>
        </nav>
    </header>

    <main>
        <section>
            <h2>Projektstruktur</h2>
            <pre><code>├── public/
│   └── index.php          # Main entry point
├── pages/                 # Regular page handlers
├── admin/                 # Admin area pages
├── src/
│   ├── Core/              # Core classes (Router, Request, Response)
│   ├── Api/               # API controllers
│   └── Admin/             # Admin controllers
├── storage/
│   ├── logs/
│   ├── cache/
│   ├── sessions/
│   └── api-keys/
├── tests/
│   ├── Feature/
│   └── Unit/
├── api.php                # API router
├── admin.php              # Admin router
└── composer.json</code></pre>

            <h2>Technologie-Stack</h2>
            <ul>
                <li><strong>PHP 8.2+</strong> mit strict types</li>
                <li><strong>FrankenPHP</strong> als performanter PHP-Server</li>
                <li><strong>Composer</strong> für Dependency Management</li>
                <li><strong>Pest</strong> für Testing</li>
                <li><strong>PHP-CS-Fixer</strong> für Code-Style</li>
                <li><strong>Twig</strong> Template Engine</li>
            </ul>
        </section>
    </main>

    <footer>
        <p>&copy; 2024 PHP Legacy Refactor Beispiel</p>
    </footer>
</body>
</html>

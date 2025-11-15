<?php

declare(strict_types=1);

use App\Core\ApiKeyManager;

$apiKeyManager = new ApiKeyManager();
$keys = $apiKeyManager->list();

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        header { background: #2c3e50; color: white; padding: 20px 0; margin-bottom: 30px; }
        header h1 { font-size: 24px; padding: 0 20px; }
        nav { background: white; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        nav a { color: #2c3e50; text-decoration: none; margin-right: 20px; font-weight: 500; }
        nav a:hover { color: #3498db; }
        .card { background: white; border-radius: 8px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .card h2 { margin-bottom: 15px; color: #2c3e50; font-size: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: 600; }
        .btn { display: inline-block; padding: 10px 20px; background: #3498db; color: white; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; }
        .btn:hover { background: #2980b9; }
        .btn-danger { background: #e74c3c; }
        .btn-danger:hover { background: #c0392b; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600; }
        .badge-success { background: #27ae60; color: white; }
        .badge-danger { background: #e74c3c; color: white; }
    </style>
</head>
<body>
    <header>
        <h1>Admin Dashboard</h1>
    </header>

    <div class="container">
        <nav>
            <a href="/admin">Dashboard</a>
            <a href="/admin/api-keys">API Keys</a>
            <a href="/">Zur Website</a>
        </nav>

        <div class="card">
            <h2>Willkommen im Admin-Bereich</h2>
            <p>Hier können Sie API-Keys verwalten und weitere Einstellungen vornehmen.</p>
        </div>

        <div class="card">
            <h2>API Keys Übersicht</h2>
            <?php if (empty($keys)): ?>
                <p>Keine API Keys vorhanden. <a href="/admin/api-keys">Erstelle deinen ersten API Key</a></p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Berechtigungen</th>
                            <th>Erstellt</th>
                            <th>Zuletzt verwendet</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($keys as $key): ?>
                            <tr>
                                <td><?= htmlspecialchars($key['name']) ?></td>
                                <td><?= htmlspecialchars(implode(', ', $key['permissions'])) ?></td>
                                <td><?= htmlspecialchars($key['created_at']) ?></td>
                                <td><?= $key['last_used_at'] ? htmlspecialchars($key['last_used_at']) : 'Nie' ?></td>
                                <td>
                                    <?php if ($key['is_active']): ?>
                                        <span class="badge badge-success">Aktiv</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Inaktiv</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p style="margin-top: 15px;">
                    <a href="/admin/api-keys" class="btn">API Keys verwalten</a>
                </p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

<?php

declare(strict_types=1);

use App\Core\ApiKeyManager;
use App\Core\Request;

$apiKeyManager = new ApiKeyManager();
$message = '';
$generatedKey = null;

// Handle form submissions
if (Request::isPost()) {
    $action = Request::post('action');

    if ($action === 'generate') {
        $name = Request::post('name');
        $permissions = Request::post('permissions', []);

        if (!empty($name)) {
            try {
                $generatedKey = $apiKeyManager->generate($name, $permissions);
                $message = '<div class="alert alert-success">API Key erfolgreich erstellt! Bitte speichern Sie den Key sicher ab - er wird nur einmal angezeigt.</div>';
            } catch (\Exception $e) {
                $message = '<div class="alert alert-error">Fehler: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
        }
    } elseif ($action === 'revoke') {
        $name = Request::post('name');
        if ($apiKeyManager->revoke($name)) {
            $message = '<div class="alert alert-success">API Key wurde deaktiviert.</div>';
        }
    } elseif ($action === 'delete') {
        $name = Request::post('name');
        if ($apiKeyManager->delete($name)) {
            $message = '<div class="alert alert-success">API Key wurde gelöscht.</div>';
        }
    }
}

$keys = $apiKeyManager->list();

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Keys verwalten</title>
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
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; color: #2c3e50; }
        .form-group input[type="text"] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        .form-group input[type="checkbox"] { margin-right: 5px; }
        .checkbox-group { display: flex; flex-wrap: wrap; gap: 15px; margin-top: 5px; }
        .checkbox-group label { font-weight: normal; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: 600; }
        .btn { display: inline-block; padding: 10px 20px; background: #3498db; color: white; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; margin-right: 5px; }
        .btn:hover { background: #2980b9; }
        .btn-small { padding: 6px 12px; font-size: 14px; }
        .btn-danger { background: #e74c3c; }
        .btn-danger:hover { background: #c0392b; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600; }
        .badge-success { background: #27ae60; color: white; }
        .badge-danger { background: #e74c3c; color: white; }
        .alert { padding: 15px; border-radius: 4px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .key-display { background: #f8f9fa; padding: 15px; border-radius: 4px; border: 2px solid #3498db; font-family: monospace; word-break: break-all; margin: 15px 0; }
    </style>
</head>
<body>
    <header>
        <h1>API Keys verwalten</h1>
    </header>

    <div class="container">
        <nav>
            <a href="/admin">Dashboard</a>
            <a href="/admin/api-keys">API Keys</a>
            <a href="/">Zur Website</a>
        </nav>

        <?= $message ?>

        <?php if ($generatedKey): ?>
            <div class="card">
                <h2>Neuer API Key erstellt</h2>
                <p><strong>Name:</strong> <?= htmlspecialchars($generatedKey['name']) ?></p>
                <p><strong>Key:</strong></p>
                <div class="key-display"><?= htmlspecialchars($generatedKey['key']) ?></div>
                <p style="color: #e74c3c; font-weight: 600;">⚠️ Speichern Sie diesen Key sicher ab! Er wird nur einmal angezeigt.</p>
            </div>
        <?php endif; ?>

        <div class="card">
            <h2>Neuen API Key erstellen</h2>
            <form method="POST">
                <input type="hidden" name="action" value="generate">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" required placeholder="z.B. Meine App">
                </div>
                <div class="form-group">
                    <label>Berechtigungen</label>
                    <div class="checkbox-group">
                        <label><input type="checkbox" name="permissions[]" value="*"> Alle (*)</label>
                        <label><input type="checkbox" name="permissions[]" value="keys:manage"> Keys verwalten</label>
                        <label><input type="checkbox" name="permissions[]" value="read"> Lesen</label>
                        <label><input type="checkbox" name="permissions[]" value="write"> Schreiben</label>
                        <label><input type="checkbox" name="permissions[]" value="delete"> Löschen</label>
                    </div>
                </div>
                <button type="submit" class="btn">API Key erstellen</button>
            </form>
        </div>

        <div class="card">
            <h2>Vorhandene API Keys</h2>
            <?php if (empty($keys)): ?>
                <p>Keine API Keys vorhanden.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Berechtigungen</th>
                            <th>Erstellt</th>
                            <th>Zuletzt verwendet</th>
                            <th>Status</th>
                            <th>Aktionen</th>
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
                                <td>
                                    <?php if ($key['is_active']): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="revoke">
                                            <input type="hidden" name="name" value="<?= htmlspecialchars($key['name']) ?>">
                                            <button type="submit" class="btn btn-small btn-danger" onclick="return confirm('Wirklich deaktivieren?')">Deaktivieren</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="name" value="<?= htmlspecialchars($key['name']) ?>">
                                        <button type="submit" class="btn btn-small btn-danger" onclick="return confirm('Wirklich löschen?')">Löschen</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

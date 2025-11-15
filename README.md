# PHP Legacy Refactor - Beispielprojekt

Ein Production-Ready Beispielprojekt für die Refaktorierung von PHP Legacy-Projekten mit modernen Tools und Best Practices.

## Features

- **Modern PHP 8.2+** mit strict types und PSR-12 konform
- **FrankenPHP/Caddy** als performanter, moderner PHP-Server (nginx-Alternative verfügbar)
- **Legacy-kompatibles URL-Routing** - behält bestehende URL-Struktur bei
- **API mit JSON-Responses** und API-Key-Authentifizierung
- **Admin-Interface** für API-Key-Verwaltung
- **Asset-Routing** mit optimalen Caching-Headers
- **PHP-CS-Fixer** für konsistenten Code-Style
- **Pest Testing** Framework mit Beispiel-Tests
- **Docker-Support** für einfaches Deployment

## Projektstruktur

```
├── public/
│   ├── index.php           # Haupt-Einstiegspunkt für alle Requests
│   ├── css/                # CSS-Dateien
│   └── js/                 # JavaScript-Dateien
├── pages/                  # Seiten-Handler (z.B. home.php, about.php)
├── admin/                  # Admin-Bereich-Seiten
│   ├── dashboard.php
│   └── api-keys.php
├── src/
│   ├── Core/               # Kern-Klassen
│   │   ├── Router.php      # URL-Routing-Logik
│   │   ├── Request.php     # HTTP-Request-Helper
│   │   ├── Response.php    # HTTP-Response-Helper
│   │   └── ApiKeyManager.php
│   ├── Api/                # API-Controller
│   │   └── KeysController.php
│   └── Admin/              # Admin-Controller
├── storage/
│   ├── logs/
│   ├── cache/
│   ├── sessions/
│   └── api-keys/           # API-Key-Speicher
├── tests/
│   ├── Unit/               # Unit-Tests
│   └── Feature/            # Feature-Tests
├── api.php                 # API-Router
├── admin.php               # Admin-Router
├── Caddyfile               # Caddy/FrankenPHP-Konfiguration
├── nginx.conf              # Nginx-Konfiguration (Alternative)
├── docker-compose.yml      # Docker-Setup für FrankenPHP
└── docker-compose.nginx.yml # Docker-Setup für nginx
```

## Installation

### Voraussetzungen

- PHP 8.2 oder höher
- Composer
- Docker & Docker Compose (empfohlen)

### Setup mit FrankenPHP (empfohlen)

1. **Repository klonen**
   ```bash
   git clone <repository-url>
   cd php-legacy-refactor
   ```

2. **Environment-Datei erstellen**
   ```bash
   cp .env.example .env
   ```

3. **Docker-Container starten**
   ```bash
   docker-compose up -d
   ```

4. **Dependencies installieren**
   ```bash
   docker-compose exec frankenphp composer install
   ```

5. **Anwendung aufrufen**
   ```
   http://localhost:8080
   ```

### Setup mit nginx (Alternative)

```bash
docker-compose -f docker-compose.nginx.yml up -d
```

### Lokale Entwicklung ohne Docker

```bash
# Dependencies installieren
composer install

# PHP Built-in Server starten
php -S localhost:8080 -t public
```

## URL-Routing

Das Routing ist kompatibel mit der alten nginx-Rewrite-Logik:

### Legacy nginx rewrites:
```nginx
rewrite ^/([^/\.]+)/([^/]+)/([^/]+)/? /index.php?page=$1&id=$2&subpage=$3 last;
rewrite ^/([^/\.]+)/([^/]+)/?$ /index.php?page=$1&id=$2 last;
rewrite ^/([^/\.]+)/?$ /index.php?page=$1 last;
```

### Neue Routing-Logik (gleiche Funktionalität):

| URL | Routing | Parameter |
|-----|---------|-----------|
| `/` | → home.php | - |
| `/about` | → pages/about.php | page=about |
| `/products/123` | → pages/products.php | page=products, id=123 |
| `/products/123/details` | → pages/products.php | page=products, id=123, subpage=details |
| `/admin` | → admin.php → admin/dashboard.php | - |
| `/admin/api-keys` | → admin.php → admin/api-keys.php | - |
| `/api/health` | → api.php | - |
| `/css/style.css` | → Static Asset (cached) | - |

### Wichtige Routes:

- **`public/index.php`** - Haupt-Einstiegspunkt, entscheidet über Routing
- **`api.php`** - Alle `/api/*` Requests
- **`admin.php`** - Alle `/admin/*` Requests
- **`pages/*.php`** - Reguläre Seiten

## API-Verwendung

### API-Key erstellen

1. Admin-Interface öffnen: `http://localhost:8080/admin/api-keys`
2. Neuen API-Key mit Berechtigungen erstellen
3. Key sicher speichern (wird nur einmal angezeigt!)

### API-Endpoints

#### Health Check (öffentlich)
```bash
curl http://localhost:8080/api/health
```

#### Mit API-Key (Bearer Token)
```bash
curl -H "Authorization: Bearer YOUR_API_KEY" \
     http://localhost:8080/api/example
```

#### Mit API-Key (Custom Header)
```bash
curl -H "X-API-Key: YOUR_API_KEY" \
     http://localhost:8080/api/example
```

#### API-Keys verwalten
```bash
# Keys auflisten
curl -H "Authorization: Bearer YOUR_ADMIN_KEY" \
     http://localhost:8080/api/keys

# Neuen Key erstellen
curl -X POST \
     -H "Authorization: Bearer YOUR_ADMIN_KEY" \
     -H "Content-Type: application/json" \
     -d '{"name":"My App","permissions":["read","write"]}' \
     http://localhost:8080/api/keys

# Key löschen
curl -X DELETE \
     -H "Authorization: Bearer YOUR_ADMIN_KEY" \
     -H "Content-Type: application/json" \
     -d '{"name":"My App"}' \
     http://localhost:8080/api/keys
```

## Testing

### Tests ausführen

```bash
# Alle Tests
composer test

# Einzelne Test-Suite
./vendor/bin/pest tests/Unit
./vendor/bin/pest tests/Feature

# Mit Coverage
composer test:coverage
```

## Code-Style

### PHP-CS-Fixer

```bash
# Code-Style prüfen
composer cs:check

# Code-Style automatisch fixen
composer cs:fix
```

## Asset-Handling

Assets werden automatisch mit optimalen Caching-Headers ausgeliefert:

- **Cache-Control:** `public, max-age=31536000, immutable`
- **Pragma:** `public`
- **Expires:** 1 Jahr in der Zukunft

Unterstützte Dateitypen:
- CSS, JS, SCSS, Maps
- Bilder: PNG, JPG, JPEG, GIF, SVG, WebP
- Fonts: TTF, WOFF, WOFF2
- Audio: MP3, OGG
- Sonstiges: ICO, WebManifest

## Deployment

### Production mit FrankenPHP

```bash
# Docker Image bauen
docker build -t php-legacy-refactor .

# Container starten
docker run -d -p 80:80 php-legacy-refactor
```

### Production mit nginx

```bash
docker-compose -f docker-compose.nginx.yml up -d
```

### Environment-Variablen

Wichtige `.env` Einstellungen für Production:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

## Sicherheit

- **API-Key-Authentifizierung** für geschützte Endpoints
- **SHA-256 Hashing** für API-Key-Speicherung
- **Security Headers** (X-Frame-Options, X-Content-Type-Options, etc.)
- **Strict Types** in allen PHP-Dateien
- **Input-Validierung** in allen Controllern

## Migration von Legacy-Projekten

### Schritt 1: URL-Struktur beibehalten

Die Router-Klasse (`src/Core/Router.php`) parst URLs im Legacy-Format. Bestehende Links funktionieren weiter.

### Schritt 2: Schrittweise Migration

1. **Neue Features** in `src/` mit modernen Klassen implementieren
2. **Legacy-Code** in `pages/` belassen
3. **Nach und nach** Legacy-Seiten zu modernen Controllern migrieren

### Schritt 3: Assets umziehen

Bestehende Assets nach `public/css/`, `public/js/` verschieben. Router erkennt und cached diese automatisch.

### Schritt 4: API hinzufügen

Neue API-Endpoints in `src/Api/` erstellen und in `api.php` registrieren.

## Beispiel: Neue Seite hinzufügen

```php
// pages/products.php
<?php
declare(strict_types=1);

use App\Core\Request;

$page = Request::get('page');      // "products"
$id = Request::get('id');          // "123"
$subpage = Request::get('subpage'); // "details"

?>
<!DOCTYPE html>
<html>
<head>
    <title>Produkt <?= htmlspecialchars($id) ?></title>
</head>
<body>
    <h1>Produkt #<?= htmlspecialchars($id) ?></h1>
    <?php if ($subpage === 'details'): ?>
        <p>Details ansicht</p>
    <?php endif; ?>
</body>
</html>
```

## Troubleshooting

### Fehler: "File not found"

- Prüfe, ob `public/index.php` als Document Root konfiguriert ist
- Bei FrankenPHP: Prüfe `Caddyfile` Konfiguration
- Bei nginx: Prüfe `nginx.conf` Konfiguration

### API gibt 401 zurück

- API-Key korrekt übergeben? (Bearer Token oder X-API-Key Header)
- API-Key aktiv und nicht revoked?
- Berechtigungen für Endpoint vorhanden?

### Assets werden nicht geladen

- Pfad korrekt? Muss mit `/` beginnen (z.B. `/css/style.css`)
- Datei existiert in `public/`?
- Browser-Cache leeren

## Lizenz

MIT License

## Autor

AuchKeiner - Beispielprojekt für PHP Legacy Refactoring

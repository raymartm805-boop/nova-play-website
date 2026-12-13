<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_name('nova_admin');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/', 'secure' => $isHttps,
        'httponly' => true, 'samesite' => 'Lax'
    ]);
    session_start();
}

function e(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $url = getenv('DATABASE_URL') ?: '';
    if ($url === '') throw new RuntimeException('Database is not configured.');
    $parts = parse_url($url);
    if (!is_array($parts) || empty($parts['host']) || empty($parts['path'])) {
        throw new RuntimeException('Database connection URL is invalid.');
    }
    $host = $parts['host'];
    $port = $parts['port'] ?? 5432;
    $name = ltrim($parts['path'], '/');
    $user = rawurldecode($parts['user'] ?? '');
    $pass = rawurldecode($parts['pass'] ?? '');
    $dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s;sslmode=require;connect_timeout=5',
        $host, $port, $name);
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}

function migrate(): void {
    static $done = false;
    if ($done) return;
    $pdo = db();
    $pdo->exec("CREATE TABLE IF NOT EXISTS admin_users (
        id BIGSERIAL PRIMARY KEY,
        email VARCHAR(254) NOT NULL UNIQUE,
        password_hash TEXT NOT NULL,
        created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS games (
        id BIGSERIAL PRIMARY KEY,
        title VARCHAR(100) NOT NULL,
        category VARCHAR(40) NOT NULL,
        description VARCHAR(500) NOT NULL DEFAULT '',
        tag VARCHAR(30) NOT NULL DEFAULT 'Featured',
        active BOOLEAN NOT NULL DEFAULT TRUE,
        created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
        updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS promotions (
        id BIGSERIAL PRIMARY KEY,
        title VARCHAR(120) NOT NULL,
        body VARCHAR(500) NOT NULL,
        active BOOLEAN NOT NULL DEFAULT TRUE,
        created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
        updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS login_attempts (
        id BIGSERIAL PRIMARY KEY,
        ip_hash CHAR(64) NOT NULL,
        attempted_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
    )");
    $pdo->exec("CREATE INDEX IF NOT EXISTS login_attempts_ip_time_idx ON login_attempts (ip_hash, attempted_at)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS games_active_idx ON games (active, id)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS promotions_active_idx ON promotions (active, id)");
    $count = (int)$pdo->query("SELECT COUNT(*) FROM games")->fetchColumn();
    if ($count === 0) {
        $seed = $pdo->prepare("INSERT INTO games (title, category, description, tag) VALUES (?, ?, ?, ?)");
        $samples = [
            ['Nova Legends','Adventure','Explore a vibrant fantasy world in this sample game listing.','Featured'],
            ['Starlight Quest','Adventure','A space-themed adventure from our illustrative catalogue.','New'],
            ['Golden Reel','Arcade','A casual arcade-style title shown for catalogue layout purposes.','Popular'],
            ['Neon Dash','Arcade','Fast-paced reflex gameplay in a neon world.','Arcade'],
            ['Mystic Cards','Card','A strategy card-game concept in the Nova catalogue.','Strategy'],
            ['Ocean Match','Puzzle','A relaxing match-style puzzle experience.','Puzzle'],
        ];
        foreach ($samples as $row) $seed->execute($row);
    }
    $count = (int)$pdo->query("SELECT COUNT(*) FROM promotions")->fetchColumn();
    if ($count === 0) {
        $seed = $pdo->prepare("INSERT INTO promotions (title, body) VALUES (?, ?)");
        $samples = [
            ['Welcome to Nova Play','Discover our latest entertainment updates and featured content.'],
            ['Explore the Catalogue','Browse categories and learn more about featured titles.'],
            ['Play Responsibly','Take breaks, set limits, and keep entertainment within your means.'],
        ];
        foreach ($samples as $row) $seed->execute($row);
    }
    $done = true;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function verify_csrf(): void {
    $sent = (string)($_POST['csrf'] ?? '');
    $known = (string)($_SESSION['csrf'] ?? '');
    if ($sent === '' || $known === '' || !hash_equals($known, $sent)) {
        http_response_code(419);
        exit('Your session expired. Please go back, refresh the page, and try again.');
    }
}

function is_admin(): bool {
    return isset($_SESSION['admin_id']) && (int)$_SESSION['admin_id'] > 0;
}

function require_admin(): void {
    if (!is_admin()) {
        header('Location: /admin/login.php');
        exit;
    }
}

function flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function take_flash(): ?array {
    $value = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return is_array($value) ? $value : null;
}

function valid_text(string $value, int $max): bool {
    $value = trim($value);
    return $value !== '' && mb_strlen($value) <= $max;
}

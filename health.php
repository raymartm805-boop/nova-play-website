<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
require_once __DIR__ . '/lib/bootstrap.php';
try {
    migrate();
    db()->query('SELECT 1');
    http_response_code(200);
    echo json_encode(['status'=>'ok','app'=>'nova-play','database'=>'ok','php'=>PHP_VERSION], JSON_UNESCAPED_SLASHES);
} catch (Throwable $ex) {
    http_response_code(503);
    echo json_encode(['status'=>'degraded','app'=>'nova-play','database'=>'unavailable'], JSON_UNESCAPED_SLASHES);
}

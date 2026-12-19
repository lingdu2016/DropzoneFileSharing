
<?php
require_once __DIR__ . '/inc/config.php';

header("Content-Type: application/json; charset=utf-8");

$free = @disk_free_space($uploadDir);

if ($free === false) {
    http_response_code(500);
    echo json_encode([
        "error" => "Disk space check failed"
    ]);
    exit;
}

echo json_encode([
    "free" => (float)$free,
    "total" => (float)$free
]);

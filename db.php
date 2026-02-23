<?php
$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: '';
$dbName = getenv('DB_NAME') ?: 'infosec_lab';

$dbPortRaw = getenv('DB_PORT');
$dbPort = 3306;
if ($dbPortRaw !== false && $dbPortRaw !== '') {
    $port = filter_var($dbPortRaw, FILTER_VALIDATE_INT);
    if ($port !== false) {
        $dbPort = (int)$port;
    }
}


try {
    $conn = mysqli_init();
    if (!$conn) {
        throw new RuntimeException('mysqli_init failed');
    }

    mysqli_real_connect($conn, $dbHost, $dbUser, $dbPass, $dbName, $dbPort);
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Database connection error';
    exit();
}

mysqli_set_charset($conn, 'utf8mb4');
?>

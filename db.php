<?php
$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: '';
$dbName = getenv('DB_NAME') ?: 'infosec_lab';

$dbPortRaw = getenv('DB_PORT');
$dbPort = 3306;
$portWasExplicit = false;
if ($dbPortRaw !== false && $dbPortRaw !== '') {
    $port = filter_var($dbPortRaw, FILTER_VALIDATE_INT);
    if ($port !== false) {
        $dbPort = (int)$port;
        $portWasExplicit = true;
    }
}


try {
    $conn = mysqli_init();
    if (!$conn) {
        throw new RuntimeException('mysqli_init failed');
    }

    mysqli_options($conn, MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
    if (defined('MYSQLI_OPT_CAN_HANDLE_EXPIRED_PASSWORDS')) {
        mysqli_options($conn, MYSQLI_OPT_CAN_HANDLE_EXPIRED_PASSWORDS, 0);
    }

    $ok = @mysqli_real_connect($conn, $dbHost, $dbUser, $dbPass, $dbName, $dbPort);
    if (!$ok && !$portWasExplicit && $dbPort === 3306) {
        $conn = mysqli_init();
        if (!$conn) {
            throw new RuntimeException('mysqli_init failed');
        }
        mysqli_options($conn, MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
        if (defined('MYSQLI_OPT_CAN_HANDLE_EXPIRED_PASSWORDS')) {
            mysqli_options($conn, MYSQLI_OPT_CAN_HANDLE_EXPIRED_PASSWORDS, 0);
        }
        $dbPort = 3307;
        $ok = @mysqli_real_connect($conn, $dbHost, $dbUser, $dbPass, $dbName, $dbPort);
    }
    if (!$ok) {
        $err = mysqli_connect_error();
        $errno = mysqli_connect_errno();
        error_log('DB connect failed (' . $errno . '): ' . $err);
        throw new RuntimeException('mysqli_real_connect failed');
    }
} catch (Throwable $e) {
    error_log('DB exception: ' . $e->getMessage());
    http_response_code(500);
    echo 'Database connection error';
    exit();
}

mysqli_set_charset($conn, 'utf8mb4');
?>

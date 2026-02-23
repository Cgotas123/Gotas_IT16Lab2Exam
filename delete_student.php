<?php
require_once 'security.php';
secure_session_start();
require_login();
include("db.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method Not Allowed';
    exit();
}

require_valid_csrf();

$id = post_int('id');
if ($id === null) {
    http_response_code(400);
    echo 'Invalid request';
    exit();
}

$stmt = mysqli_prepare($conn, 'DELETE FROM students WHERE id = ?');
if (!$stmt) {
    flash_set('error', 'Delete failed');
    header('Location: dashboard.php');
    exit();
}

mysqli_stmt_bind_param($stmt, 'i', $id);
$ok = mysqli_stmt_execute($stmt);
$affected = mysqli_stmt_affected_rows($stmt);
mysqli_stmt_close($stmt);

if (!$ok) {
    flash_set('error', 'Delete failed');
} elseif ($affected < 1) {
    flash_set('error', 'Student not found');
} else {
    flash_set('success', 'Student deleted');
}

header("Location: dashboard.php");
exit();
?>

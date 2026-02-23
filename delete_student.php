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
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

header("Location: dashboard.php");
exit();
?>

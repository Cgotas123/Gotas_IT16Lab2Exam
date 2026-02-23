<?php
require_once 'security.php';
secure_session_start();
include("db.php");

if(isset($_POST['login'])){

    $username = post_string('username', 100);
    $password = post_string('password', 255);

    if ($username === '' || $password === '') {
        flash_set('error', 'Invalid login');
    } else {
        $stmt = mysqli_prepare($conn, 'SELECT id, username, password FROM users WHERE username = ? LIMIT 1');
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 's', $username);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            $user = $result ? mysqli_fetch_assoc($result) : null;
            mysqli_stmt_close($stmt);

            if ($user && is_string($user['password'])) {
                $stored = (string)$user['password'];
                $isHash = (str_starts_with($stored, '$2y$') || str_starts_with($stored, '$argon2'));

                $ok = false;
                if ($isHash) {
                    $ok = password_verify($password, $stored);
                } else {
                    $ok = hash_equals($stored, $password);
                    if ($ok) {
                        $newHash = password_hash($password, PASSWORD_DEFAULT);
                        $stmtUpdate = mysqli_prepare($conn, 'UPDATE users SET password = ? WHERE id = ?');
                        if ($stmtUpdate) {
                            $uid = (int)$user['id'];
                            mysqli_stmt_bind_param($stmtUpdate, 'si', $newHash, $uid);
                            mysqli_stmt_execute($stmtUpdate);
                            mysqli_stmt_close($stmtUpdate);
                        }
                    }
                }

                if ($ok) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = (int)$user['id'];
                    $_SESSION['username'] = $user['username'];
                    header("Location: dashboard.php");
                    exit();
                }
            }
        }

        flash_set('error', 'Invalid login');
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Admin Login</h2>

    <?php
    $error = flash_get('error');
    if ($error !== '') {
        echo '<div class="alert error">' . e($error) . '</div>';
    }
    ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button name="login">Login</button>
    </form>
</div>

</body>
</html>

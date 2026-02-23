<?php
require_once 'security.php';
secure_session_start();
require_login();
include("db.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Welcome <?php echo e((string)($_SESSION['username'] ?? '')); ?></h2>

<?php
$success = flash_get('success');
$error = flash_get('error');
if ($success !== '') {
    echo '<div class="alert success">' . e($success) . '</div>';
}
if ($error !== '') {
    echo '<div class="alert error">' . e($error) . '</div>';
}
?>

<div class="row">
    <a class="btn secondary" href="add_student.php">Add Student</a>
    <a class="btn secondary" href="logout.php">Logout</a>
</div>

<h3>Student List</h3>

<table>
<tr>
    <th>ID</th>
    <th>Student ID</th>
    <th>Full Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Action</th>
</tr>

<?php
$stmt = mysqli_prepare($conn, 'SELECT s.id, s.student_id, s.fullname, s.email, c.code AS course_code FROM students s LEFT JOIN courses c ON c.id = s.course_id ORDER BY s.id DESC');
$result = null;
if ($stmt) {
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
}

while($result && ($row = mysqli_fetch_assoc($result))){
?>
<tr>
    <td><?php echo e((string)$row['id']); ?></td>
    <td><?php echo e((string)$row['student_id']); ?></td>
    <td><?php echo e((string)$row['fullname']); ?></td>
    <td><?php echo e((string)$row['email']); ?></td>
    <td><?php echo e((string)$row['course_code']); ?></td>
    <td>
        <form method="POST" action="delete_student.php" style="display:inline;" onsubmit="return confirm('Delete this student?');">
            <input type="hidden" name="csrf_token" value="<?php echo e(get_csrf_token()); ?>">
            <input type="hidden" name="id" value="<?php echo e((string)$row['id']); ?>">
            <button type="submit">Delete</button>
        </form>
    </td>
</tr>
<?php } ?>

</table>

<?php
if ($stmt) {
    mysqli_stmt_close($stmt);
}
?>

</div>

</body>
</html>

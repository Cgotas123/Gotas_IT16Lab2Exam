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

<h2>Welcome <?php echo e((string)($_SESSION['username'] ?? '')); ?></h2>

<a href="add_student.php">Add Student</a> |
<a href="logout.php">Logout</a>

<h3>Student List</h3>

<table border="1">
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
        <form method="POST" action="delete_student.php" style="display:inline;">
            <input type="hidden" name="csrf_token" value="<?php echo e(get_csrf_token()); ?>">
            <input type="hidden" name="id" value="<?php echo e((string)$row['id']); ?>">
            <button type="submit">Delete</button>
        </form>
    </td>
</tr>
<?php } ?>

<?php
if ($stmt) {
    mysqli_stmt_close($stmt);
}
?>

</table>

</body>
</html>

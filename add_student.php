<?php
require_once 'security.php';
secure_session_start();
require_login();
include("db.php");

if(isset($_POST['add'])){

    require_valid_csrf();

    $student_id = post_string('student_id', 50);
    $fullname = post_string('fullname', 100);
    $email = post_string('email', 100);
    $course = post_string('course', 50);
    $course_description = post_string('course_description', 255);

    $emailOk = ($email === '') ? false : (filter_var($email, FILTER_VALIDATE_EMAIL) !== false);

    if ($student_id === '' || $fullname === '' || !$emailOk || $course === '') {
        echo 'Invalid input';
    } else {
        $courseId = null;
        $stmtCourse = mysqli_prepare($conn, 'SELECT id FROM courses WHERE code = ? LIMIT 1');
        if ($stmtCourse) {
            mysqli_stmt_bind_param($stmtCourse, 's', $course);
            mysqli_stmt_execute($stmtCourse);
            $resCourse = mysqli_stmt_get_result($stmtCourse);
            $rowCourse = $resCourse ? mysqli_fetch_assoc($resCourse) : null;
            mysqli_stmt_close($stmtCourse);
            if ($rowCourse && isset($rowCourse['id'])) {
                $courseId = (int)$rowCourse['id'];
            }
        }

        if ($courseId === null) {
            $stmtInsertCourse = mysqli_prepare($conn, 'INSERT INTO courses (code, description) VALUES (?, ?)');
            if ($stmtInsertCourse) {
                mysqli_stmt_bind_param($stmtInsertCourse, 'ss', $course, $course_description);
                mysqli_stmt_execute($stmtInsertCourse);
                $courseId = (int)mysqli_insert_id($conn);
                mysqli_stmt_close($stmtInsertCourse);
            }
        }

        if ($courseId !== null) {
            $stmt = mysqli_prepare($conn, 'INSERT INTO students (student_id, fullname, email, course_id) VALUES (?, ?, ?, ?)');
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'sssi', $student_id, $fullname, $email, $courseId);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
                header("Location: dashboard.php");
                exit();
            }
        }

        echo 'Failed to add student';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
</head>
<body>

<h2>Add Student</h2>

<form method="POST">
    <input type="hidden" name="csrf_token" value="<?php echo e(get_csrf_token()); ?>">
    Student ID: <input type="text" name="student_id"><br>
    Full Name: <input type="text" name="fullname"><br>
    Email: <input type="text" name="email"><br>
    Course: <input type="text" name="course"><br>
    Course Description: <input type="text" name="course_description"><br>
    <button name="add">Add</button>
</form>

</body>
</html>

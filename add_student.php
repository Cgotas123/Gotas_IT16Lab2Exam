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
        flash_set('error', 'Invalid input');
        header('Location: add_student.php');
        exit();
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
                flash_set('success', 'Student added');
                header("Location: dashboard.php");
                exit();
            }
        }

        flash_set('error', 'Failed to add student');
        header('Location: add_student.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Add Student</h2>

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

    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo e(get_csrf_token()); ?>">
        <input type="text" name="student_id" placeholder="Student ID" required><br>
        <input type="text" name="fullname" placeholder="Full Name" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="text" name="course" placeholder="Course Code" required><br>
        <input type="text" name="course_description" placeholder="Course Description"><br>
        <div class="row">
            <a class="btn secondary" href="dashboard.php">Back</a>
            <button name="add">Add</button>
        </div>
    </form>
</div>

</body>
</html>

<?php
session_start();
require_once('Config/db.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $school_id = $_POST['school_id'];
    $course_id = $_POST['course_id'];
    $tuition_fee = $_POST['tuition_fee'];
    $max_tuition_fee = $_POST['max_tuition_fee'];

    $query = "INSERT INTO school_courses (school_id, course_id, tuition_fee, max_tuition_fee) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, 'iidd', $school_id, $course_id, $tuition_fee, $max_tuition_fee);
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Course added successfully!";
    } else {
        $_SESSION['error'] = "Error adding course: " . mysqli_error($con);
    }
    mysqli_stmt_close($stmt);
}

header("Location: AdminCourseBySchool.php");
exit();
?>
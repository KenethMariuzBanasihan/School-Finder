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

    $query = "UPDATE school_courses SET tuition_fee = ?, max_tuition_fee = ? WHERE id = ? AND school_id = ?";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, 'didi', $tuition_fee, $max_tuition_fee, $course_id, $school_id); 
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Course updated successfully!";
    } else {
        $_SESSION['error'] = "Error updating course: " . mysqli_error($con);
    }
    mysqli_stmt_close($stmt);
}

header("Location: AdminCourseBySchool.php");
exit();
?>

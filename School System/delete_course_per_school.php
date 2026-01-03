<?php
session_start();
require_once('Config/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $school_id = $_GET['school_id'];
    $course_id = $_GET['course_id'];

    $query = "DELETE FROM school_courses WHERE id = ? AND school_id = ?";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, 'ii', $course_id, $school_id);
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Course deleted successfully!";
    } else {
        $_SESSION['error'] = "Error deleting course: " . mysqli_error($con);
    }
    mysqli_stmt_close($stmt);
}

header("Location: AdminCourseBySchool.php"); 
exit();
?>

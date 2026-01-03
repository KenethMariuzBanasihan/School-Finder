<?php
session_start();
require_once('Config/db.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $query = "DELETE FROM courses WHERE id = ?";
    $stmt = mysqli_prepare($con, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: AdminCourseList.php");
            exit();
        } else {
            die("Error executing query: " . mysqli_stmt_error($stmt));
        }
    } else {
        die("Error preparing statement: " . mysqli_error($con));
    }
} else {
    die("No course ID specified.");
}
?>

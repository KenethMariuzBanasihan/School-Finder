<?php
session_start();
require_once('Config/db.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $category = isset($_POST['category']) ? trim($_POST['category']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';

    if (empty($name)) {
        die("Course name is required.");
    }
    $max_id_query = "SELECT COALESCE(MAX(id), 0) AS max_id FROM courses";
    $max_id_result = mysqli_query($con, $max_id_query);
    $max_id_row = mysqli_fetch_assoc($max_id_result);
    $next_id = $max_id_row['max_id'] + 1;
    $query = "INSERT INTO courses (id, name, category, Description) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "isss", $next_id, $name, $category, $description);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: AdminCourseList.php"); 
            exit();
        } else {
            die("Error executing query: " . mysqli_stmt_error($stmt));
        }
    } else {
        die("Error preparing statement: " . mysqli_error($con));
    }
}
mysqli_close($con);
?>
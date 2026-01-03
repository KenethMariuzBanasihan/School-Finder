<?php
session_start();
require_once('Config/db.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id']; 
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $category = isset($_POST['category']) ? trim($_POST['category']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    if (empty($name)) {
        die("Course name is required.");
    }
    $query = "UPDATE courses SET name = ?, category = ?, Description = ? WHERE id = ?";
    $stmt = mysqli_prepare($con, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssi", $name, $category, $description, $id);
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
    if (isset($_GET['id'])) {
        $id = (int)$_GET['id'];

        $query = "SELECT * FROM courses WHERE id = ?";
        $stmt = mysqli_prepare($con, $query);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if ($result) {
                $course = mysqli_fetch_assoc($result);
            }

            mysqli_stmt_close($stmt);
        } else {
            die("Error preparing statement: " . mysqli_error($con));
        }
    } else {
        die("No course ID specified.");
    }
}
mysqli_close($con);
?>

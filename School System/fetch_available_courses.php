<?php
session_start();
require_once('Config/db.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if (isset($_POST['school_id'])) {
    $school_id = intval($_POST['school_id']);
    $query = "SELECT id, name FROM courses 
              WHERE id NOT IN (SELECT course_id FROM school_courses WHERE school_id = ?)";
    
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, 'i', $school_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $options = '<option value="">--Select a Course--</option>';
    while ($row = mysqli_fetch_assoc($result)) {
        $options .= '<option value="' . htmlspecialchars($row['id']) . '">' . htmlspecialchars($row['name']) . '</option>';
    }

    echo $options;
}
?>

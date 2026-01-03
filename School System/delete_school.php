<?php
session_start();
require_once('Config/db.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $deleteQuery = "DELETE FROM schools WHERE id = $id";
    if (mysqli_query($con, $deleteQuery)) {
        header('Location: AdminSchoolList.php');
        exit(); 
    } else {
        die("Deletion failed: " . mysqli_error($con));
    }
} else {
    die("No school ID provided.");
}
?>

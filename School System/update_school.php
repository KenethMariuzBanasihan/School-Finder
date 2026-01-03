<?php
session_start();
require_once('Config/db.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM schools WHERE id = $id";
    $result = mysqli_query($con, $query);
    $school = mysqli_fetch_assoc($result);
    if (!$school) {
        die("School not found.");
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = mysqli_real_escape_string($con, $_POST['name']);
        $schoolcode = mysqli_real_escape_string($con, $_POST['schoolcode']);
        $address = mysqli_real_escape_string($con, $_POST['address']);
        $email = mysqli_real_escape_string($con, $_POST['email']);
        $contact = mysqli_real_escape_string($con, $_POST['contact']);
        $logo = $school['Logo']; 
        if (isset($_POST['remove_logo'])) {
            $logo = null;
        } elseif (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $logo = file_get_contents($_FILES['logo']['tmp_name']); 
        }
        $background = $school['background'];
        if (isset($_POST['remove_background'])) {
            $background = null; 
        } elseif (isset($_FILES['background']) && $_FILES['background']['error'] === UPLOAD_ERR_OK) {
            $background = file_get_contents($_FILES['background']['tmp_name']);
        }
        $updateQuery = "UPDATE schools SET 
            name = '$name', 
            schoolcode = '$schoolcode', 
            Address = '$address', 
            email = '$email', 
            contact = '$contact', 
            Logo = " . ($logo !== null ? "'" . mysqli_real_escape_string($con, $logo) . "'" : "NULL") . ", 
            background = " . ($background !== null ? "'" . mysqli_real_escape_string($con, $background) . "'" : "NULL") . " 
            WHERE id = $id";

        if (mysqli_query($con, $updateQuery)) {
            header('Location: AdminSchoolList.php');
            exit(); 
        } else {
            die("Update failed: " . mysqli_error($con));
        }
    }
} else {
    die("No school ID provided.");
}
?>
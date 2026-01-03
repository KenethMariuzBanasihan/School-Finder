<?php
session_start();
require_once('Config/db.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
function fileToBlob($file) {
    if (isset($file) && $file['error'] == 0) {
        return file_get_contents($file['tmp_name']); 
    }
    return null; 
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $max_id_query = "SELECT COALESCE(MAX(id), 0) AS max_id FROM schools";
    $max_id_result = mysqli_query($con, $max_id_query);
    
    if (!$max_id_result) {
        die("Database query failed: " . mysqli_error($con));
    }

    $max_id_row = mysqli_fetch_assoc($max_id_result);
    $next_id = $max_id_row['max_id'] + 1; 
    $school_id = $_POST['id'] ?? null;
    $name = $_POST['name'];
    $schoolcode = $_POST['schoolcode'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $logoBlob = fileToBlob($_FILES['logo']);
    $backgroundBlob = fileToBlob($_FILES['background']);
    $query = "INSERT INTO schools (id, name, schoolcode, Address, email, contact, Logo, background) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    if ($stmt = mysqli_prepare($con, $query)) {
        mysqli_stmt_bind_param($stmt, 'isssssss', $next_id, $name, $schoolcode, $address, $email, $contact, $logoBlob, $backgroundBlob);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: AdminSchoolList.php");
            exit();
        } else {
            echo "Error: Could not execute the query: $query. " . mysqli_error($con);
        }
        
        mysqli_stmt_close($stmt);
    } else {
        echo "Error: Could not prepare the query: $query. " . mysqli_error($con);
    }
}
mysqli_close($con);
?>

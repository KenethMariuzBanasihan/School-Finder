<?php
session_start();
require_once('Config/db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $questionContent = mysqli_real_escape_string($con, $_POST['question_content']);
    $category = mysqli_real_escape_string($con, $_POST['category']);
    $query = "INSERT INTO questions (QuestionCont, category) VALUES ('$questionContent', '$category')";
    if (mysqli_query($con, $query)) {
        $_SESSION['success_message'] = 'Question added successfully!';
        header('Location: AdminQuestionList.php');
        exit;
    } else {
        $_SESSION['error_message'] = 'Error adding question: ' . mysqli_error($con);
        header('Location: AdminQuestionList.php');
        exit;
    }
}

header('Location: AdminQuestionList.php');
exit;
?>

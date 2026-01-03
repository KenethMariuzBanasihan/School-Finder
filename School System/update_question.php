<?php
session_start();
require_once('Config/db.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if (isset($_POST['question_id'], $_POST['question_content'], $_POST['category'])) {
    $questionId = (int)$_POST['question_id'];
    $questionContent = mysqli_real_escape_string($con, $_POST['question_content']);
    $category = mysqli_real_escape_string($con, $_POST['category']);
    $query = "UPDATE questions SET QuestionCont = '$questionContent', category = '$category' WHERE Question_ID = $questionId";
    if (mysqli_query($con, $query)) {

        $_SESSION['success_message'] = 'Question updated successfully!';
    } else {

        $_SESSION['error_message'] = 'Error updating question: ' . mysqli_error($con);
    }
} else {

    $_SESSION['error_message'] = 'Missing required fields for updating the question.';
}

header('Location: AdminQuestionList.php');
exit;
?>

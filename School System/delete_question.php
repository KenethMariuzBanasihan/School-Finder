<?php
session_start();
require_once('Config/db.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if (isset($_GET['question_id'])) {
    $questionId = (int)$_GET['question_id']; 
    $query = "DELETE FROM questions WHERE Question_ID = $questionId";
    if (mysqli_query($con, $query)) {
        $_SESSION['success_message'] = 'Question deleted successfully!';
    } else {
        $_SESSION['error_message'] = 'Error deleting question: ' . mysqli_error($con);
    }
} else {
    $_SESSION['error_message'] = 'No question ID provided for deletion.';
}

header('Location: AdminQuestionList.php');
exit;
?>

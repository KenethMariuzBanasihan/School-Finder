<?php
session_start();
require_once('Config/db.php');

$questionsPerPage = 5;
$totalQuestionsSql = "SELECT COUNT(*) AS total FROM questions";
$totalResult = $con->query($totalQuestionsSql);
$totalQuestions = $totalResult->fetch_assoc()['total'];

if (!isset($_SESSION['question_ids'])) {
    $allQuestionsSql = "SELECT Question_ID FROM questions";
    $allQuestionsResult = $con->query($allQuestionsSql);
    $questionIds = [];

    while ($row = $allQuestionsResult->fetch_assoc()) {
        $questionIds[] = $row['Question_ID'];
    }
    $_SESSION['question_ids'] = $questionIds;
}

if (!isset($_SESSION['current_page'])) {
    $_SESSION['current_page'] = 1;
}

function collectAnswersByCategory($answers)
{
    $categoryAnswers = [];

    foreach ($answers as $key => $value) {
        if (preg_match('/question_(\d+)/', $key, $matches)) {
            $questionId = $matches[1];
            if (isset($_SESSION['categories']["question_$questionId"])) {
                $category = $_SESSION['categories']["question_$questionId"];
                $categoryAnswers[$category][$questionId] = $value;
            }
        }
    }
    return $categoryAnswers;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'question_') === 0) {
            $_SESSION['answers'][$key] = htmlspecialchars($value);
        }
    }

    $answersByCategory = collectAnswersByCategory($_POST);
    $_SESSION['categorized_answers'] = $answersByCategory;

    if ($_SESSION['current_page'] * $questionsPerPage < $totalQuestions) {
        $_SESSION['current_page']++;
    } else {
        header("Location: Result.php");
        exit();
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'previous' && $_SESSION['current_page'] > 1) {
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'question_') === 0) {
            $_SESSION['answers'][$key] = htmlspecialchars($value);
        }
    }
    $_SESSION['current_page']--;
}

$offset = ($_SESSION['current_page'] - 1) * $questionsPerPage;
$currentQuestionIds = array_slice($_SESSION['question_ids'], $offset, $questionsPerPage);
$questionIdsString = implode(',', $currentQuestionIds);
$sql = "SELECT Question_ID, QuestionCont, category FROM questions WHERE Question_ID IN ($questionIdsString)";
$result = $con->query($sql);
$totalPages = ceil($totalQuestions / $questionsPerPage);
$progressPercentage = (($_SESSION['current_page'] - 1) / $totalPages) * 100;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calamba College Finder</title>
    <link rel="stylesheet" href="CSS/style4.css">
</head>

<body>
    <?php
    $nav_links = [
        'Home' => 'index.php',
        'Course Test' => 'restart.php',
        'School List' => 'SchoolModule.php'
    ];
    $footer_logo = "Images/Logo2.png";
    ?>

    <header class="header" id="mainHeader">
        <a href="index.php" class="logo"><img src="Images/Lgoo2.png" alt="Logo"></a>
        <nav class="navbar">
            <?php
            foreach ($nav_links as $title => $url) {
                $active = ($title == 'Course Test') ? 'active' : '';
                echo "<a href='$url' class='$active'>$title</a>";
            }
            ?>
        </nav>
    </header>
    <div id="instructionsModal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <h1>Instructions for the Career Test</h1>
            <p>Welcome to the Calamba College Finder Career Test! This test is designed to help you determine your ideal
                program based on your interests and preferences. Here are some important guidelines before you begin:</p>
            <ul>
                <ul>•Read each question carefully and select the answer that best reflects your opinion.</ul>
                <ul>•There are five response options ranging from "Strongly Disagree" to "Strongly Agree."</ul>
                <ul>•Once you submit an answer, it will be saved. You may navigate back to review the result.</ul>
                <ul>•You can monitor your progress via the progress bar displayed at the top of the test page.</ul>
                <ul>•Upon completion, you will be directed to the results page to view your Program and schools recommendations.</ul>
            </ul>
            <p>Good luck!</p>
            <div class="button-container">
                <button id="startTestBtn" type="button" class="submit-btn">Start Test</button>
            </div>
        </div>
    </div>

    <section class="questions-container">
        <div class="progress-container">
            <div class="progress-bar" style="width: <?php echo $progressPercentage; ?>%;">
                <?php echo round($progressPercentage); ?>%
            </div>
        </div>
        <form method="post" action="CareerTest.php">
            <?php if ($result->num_rows > 0): ?>
                <?php
                $QuestionNumber = ($questionsPerPage * ($_SESSION['current_page'] - 1)) + 1;
                ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <p>
                        <span><?php echo $QuestionNumber; ?>. </span>
                        <?php echo htmlspecialchars($row['QuestionCont']); ?>
                    </p>
                    <div class="question-item">
                        <?php
                        $questionId = htmlspecialchars($row['Question_ID']);
                        $category = htmlspecialchars($row['category']);
                        $savedAnswer = isset($_SESSION['answers']["question_$questionId"]) ? $_SESSION['answers']["question_$questionId"] : null;
                        if ($savedAnswer !== null && !isset($_SESSION['categories']["question_$questionId"])) {
                            $_SESSION['categories']["question_$questionId"] = $category;
                        }
                        ?>
                        <label><input type="radio" name="question_<?php echo $questionId; ?>" value="1" <?php echo ($savedAnswer == '1') ? 'checked' : ''; ?>> Strongly Disagree</label>
                        <label><input type="radio" name="question_<?php echo $questionId; ?>" value="2" <?php echo ($savedAnswer == '2') ? 'checked' : ''; ?>> Disagree</label>
                        <label><input type="radio" name="question_<?php echo $questionId; ?>" value="3" <?php echo ($savedAnswer == '3') ? 'checked' : ''; ?>> Neutral</label>
                        <label><input type="radio" name="question_<?php echo $questionId; ?>" value="4" <?php echo ($savedAnswer == '4') ? 'checked' : ''; ?>> Agree</label>
                        <label><input type="radio" name="question_<?php echo $questionId; ?>" value="5" <?php echo ($savedAnswer == '5') ? 'checked' : ''; ?>> Strongly Agree</label>
                    </div>
                    <?php
                    $QuestionNumber++;
                endwhile; ?>
            <?php endif; ?>

            <div class="button-container">
                <?php if ($_SESSION['current_page'] > 1): ?>
                    <a href="CareerTest.php?action=previous" class="previous-btn"><button type="button"
                            class="submit-btn">Previous</button></a>
                <?php endif; ?>
                <?php if ($_SESSION['current_page'] < $totalPages): ?>
                    <button type="submit" class="submit-btn">Next</button>
                <?php else: ?>
                    <button type="submit" class="submit-btn">Submit</button>
                <?php endif; ?>
            </div>
        </form>
        <a href="restart.php" class="reset-btn">Reset</a>
        <a href="result.php" class="result-btn">See latest Test Result</a>
    </section>
    <script>
        let lastScrollTop = 0;

        window.addEventListener('scroll', function () {
            let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            const header = document.getElementById('mainHeader');
            if (scrollTop > lastScrollTop) {
                header.style.top = "-250px";
            } else {
                header.style.top = "0";
            }
            lastScrollTop = scrollTop;
        });

        function validateForm() {
            const questions = document.querySelectorAll('.question-item');
            let isValid = true;

            questions.forEach(question => {
                const radios = question.querySelectorAll('input[type="radio"]');
                const labels = question.querySelectorAll('label');
                labels.forEach(label => label.classList.remove('unanswered'));
                const existingError = question.querySelector('.error-message');
                if (existingError) {
                    existingError.remove();
                }
                let answered = Array.from(radios).some(radio => radio.checked);
                if (!answered) {
                    isValid = false;
                    labels.forEach(label => label.classList.add('unanswered'));
                }

            });

            return isValid;
        }

        document.querySelector('form').addEventListener('submit', function (event) {
            if (!validateForm()) {
                event.preventDefault();
            }
        });
        var modal = document.getElementById("instructionsModal");
        function showModal() {
            modal.style.display = "block";
        }
        var span = document.getElementsByClassName("close-btn")[0];
        span.onclick = function () {
            modal.style.display = "none";
        }
        window.onclick = function (event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
        var startTestBtn = document.getElementById("startTestBtn");
        startTestBtn.onclick = function () {
            modal.style.display = "none";

        }
        window.onload = function () {
            showModal();
        }

    </script>
    <footer class="section-background2 main-footer">
        <img src="<?php echo $footer_logo; ?>" alt="Footer Logo">
    </footer>
</body>

</html>
<?php
session_start();
require_once('Config/db.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT Question_ID, QuestionCont, category FROM questions ORDER BY Question_ID";
$result = mysqli_query($con, $query);

$questions = [];
while ($row = mysqli_fetch_assoc($result)) {
    $questions[] = $row;
}
$category_query = "SELECT DISTINCT category FROM courses";
$category_result = mysqli_query($con, $category_query);
$categories = [];
if ($category_result) {
    while ($row = mysqli_fetch_assoc($category_result)) {
        $categories[] = $row['category'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questions List</title>
    <link rel="stylesheet" href="CSS/style7.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>

<body>
    <header class="header" id="mainHeader">
        <button class="openbtn" onclick="toggleNav()">☰</button>
        <img src="Images/Lgoo2.png" class="logo" alt="Logo">
    </header>

    <div id="mySidenav" class="sidenav">
    <a href="AdminSchoolList.php" class="nav-link" onclick="setActiveLink(this)">Schools</a>
    <a href="AdminCourseList.php" class="nav-link" onclick="setActiveLink(this)">Courses</a>
    <a href="AdminQuestionList.php" class="nav-link" onclick="setActiveLink(this)">Questions in Career Test</a>
    <a href="AdminCourseBySchool.php" class="nav-link" onclick="setActiveLink(this)">School's Courses</a>
    <a href="logout.php" class="nav-link" onclick="setActiveLink(this)">Logout</a>
</div>


    <h2>Questions List</h2>
    <table class="courses-table">
        <thead>
            <tr>
                <th>Question</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($questions as $question): ?>
                <tr>
                    <td><?= htmlspecialchars($question['QuestionCont']) ?></td>
                    <td><?= htmlspecialchars($question['category']) ?></td>
                    <td>
                        <button
                            onclick="openUpdateQuestionModal(<?= $question['Question_ID'] ?>, '<?= addslashes($question['QuestionCont']) ?>', '<?= addslashes($question['category']) ?>')">Update</button>
                        <button onclick="deleteQuestion(<?= $question['Question_ID'] ?>)">Delete</button>
                    </td>
                </tr>
            <?php endforeach; ?>

            <tr>
                <td colspan="4" style="text-align: center;">
                    <button onclick="openAddQuestionModal()">Add New Question</button>
                </td>
            </tr>
        </tbody>
    </table>

    <div id="addQuestionModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeAddQuestionModal()">&times;</span>
            <h2>Add New Question</h2>
            <form id="addQuestionForm" method="POST" action="add_question.php">
                <label for="questionContent">Question Content:</label>
                <input type="text" id="questionContent" name="question_content" required
                    placeholder="Enter question content">
                <label for="category">Category:</label>
                <select id="category" name="category" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo htmlspecialchars($category); ?>">
                            <?php echo htmlspecialchars($category); ?>
                        </option>
                    <?php endforeach; ?>
                    <input type="submit" value="Add Question">
            </form>
        </div>
    </div>

    <div id="updateQuestionModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeUpdateQuestionModal()">&times;</span>
            <h2>Update Question</h2>
            <form id="updateQuestionForm" method="POST" action="update_question.php">
                <input type="hidden" id="updateQuestionId" name="question_id" value="">
                <label for="updateQuestionContent">Question Content:</label>
                <input type="text" id="updateQuestionContent" name="question_content" required
                    placeholder="Update question content">
                <label for="updateCategory">Category:</label>
                <select id="updateCategory" name="category" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo htmlspecialchars($category); ?>">
                            <?php echo htmlspecialchars($category); ?>
                        </option>
                    <?php endforeach; ?>
                </select><br>
                <input type="submit" value="Update Question">
            </form>
        </div>
    </div>

    <script>
        function toggleNav() {
            const sidenav = document.getElementById("mySidenav");
            const header = document.getElementById("mainHeader");

            if (sidenav.style.left === "0px") {
                sidenav.style.left = "-250px";
                header.style.marginLeft = "0";
            } else {
                sidenav.style.left = "0px";
                header.style.marginLeft = "250px";
            }
        }

        function openAddQuestionModal() {
            document.getElementById("addQuestionModal").style.display = "block";
        }

        function closeAddQuestionModal() {
            document.getElementById("addQuestionModal").style.display = "none";
        }

        function openUpdateQuestionModal(questionId, questionContent, category) {
            document.getElementById("updateQuestionId").value = questionId;
            document.getElementById("updateQuestionContent").value = questionContent;
            document.getElementById("updateCategory").value = category;
            document.getElementById("updateQuestionModal").style.display = "block";
        }

        function closeUpdateQuestionModal() {
            document.getElementById("updateQuestionModal").style.display = "none";
        }

        function deleteQuestion(questionId) {
            if (confirm("Are you sure you want to delete this question?")) {
                window.location.href = "delete_question.php?question_id=" + questionId;
            }
        }
    </script>
</body>

</html>
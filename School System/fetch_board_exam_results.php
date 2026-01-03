<?php
session_start();
require_once('Config/db.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if (isset($_POST['school_id']) && isset($_POST['course_id'])) {
    $school_id = intval($_POST['school_id']);
    $course_id = intval($_POST['course_id']);

    $query = "SELECT * FROM board_exam_overall WHERE school_id = $school_id AND course_id = $course_id";
    $examResult = mysqli_query($con, $query);

    if ($examResult && mysqli_num_rows($examResult) > 0) {
        echo '<div class="courses-table">
                <h1>Board Exam Overall Results</h1>
                <table>
                    <thead>
                        <tr>
                            <th>Exam Date</th>
                            <th>Total Passers</th>
                            <th>Conditional</th>
                            <th>Total Examinees</th>
                            <th>Passing Rate (%)</th>
                        </tr>
                    </thead>
                    <tbody>';

        while ($examRow = mysqli_fetch_assoc($examResult)) {
            echo '<tr>
                    <td>' . htmlspecialchars($examRow['ExamDate']) . '</td>
                    <td>' . htmlspecialchars($examRow['passer']) . '</td>
                    <td>' . ($examRow['conditional'] !== null ? htmlspecialchars($examRow['conditional']) : 'N/A') . '</td>
                    <td>' . htmlspecialchars($examRow['Examinees']) . '</td>
                    <td>' . number_format($examRow['passing_rate'], 2) . '%</td>
                </tr>';
        }

        echo '</tbody></table></div>';
    } else {
        echo '<p>No board exam results available for this course.</p>';
    }
}
?>
